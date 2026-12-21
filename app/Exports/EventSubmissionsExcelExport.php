<?php

namespace App\Exports;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventSubmissionsExcelExport implements Responsable
{
    protected $eventForm;
    protected $submissions;

    public function __construct($eventForm, $submissions)
    {
        $this->eventForm = $eventForm;
        $this->submissions = $submissions;
    }

    public function toResponse($request): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Pengajuan Peserta');

        $fields = $this->eventForm->fields;

        // Base headers
        $headers = [
            'No',
            'Kode Registrasi',
            'Tanggal Submit',
            'Tipe Pendaftar',
            'Nama Pendaftar / Brand',
            'Email',
            'No. WhatsApp',
            'Status Pengajuan',
        ];

        // Append dynamic field headers
        foreach ($fields as $field) {
            $headers[] = $field->label;
        }
        $headers[] = 'Foto / Lampiran';

        $sheet->fromArray($headers, null, 'A1');

        $lastColLetter = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle("A1:{$lastColLetter}1")->getFont()->setBold(true);
        $sheet->getStyle("A1:{$lastColLetter}1")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle("A1:{$lastColLetter}1")->getFill()->getStartColor()->setARGB('D9E1F2');

        $rowNum = 2;
        $no = 1;

        foreach ($this->submissions as $submission) {
            $colIndex = 1;
            $cellCoord = fn($c, $r) => Coordinate::stringFromColumnIndex($c) . $r;

            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), $no++);
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), (string) ($submission->registration_code ?: '-'));
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), optional($submission->submitted_at)->format('Y-m-d H:i') ?: '-');
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), ucfirst($submission->applicant_type ?: ($submission->umkm_id ? 'umkm' : 'pelaku usaha')));
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), (string) ($submission->umkm?->nama_brand ?? $submission->applicant_name ?? '-'));
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), (string) ($submission->umkm?->user?->email ?? $submission->applicant_email ?? '-'));
            
            $waVal = $submission->umkm?->no_wa ?: ($submission->applicant_phone ?: '-');
            $sheet->setCellValueExplicit($cellCoord($colIndex++, $rowNum), (string) $waVal, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), ucfirst($submission->status));

            // Dynamic answers
            foreach ($fields as $field) {
                $answer = $submission->answers->firstWhere('form_field_id', $field->id);
                $val = '-';
                if ($answer) {
                    $v = $answer->value;
                    if (is_array($v)) {
                        $val = implode(', ', $v);
                    } else {
                        $val = (string) $v;
                    }
                }
                $sheet->setCellValue($cellCoord($colIndex++, $rowNum), $val);
            }

            // Lampiran Foto / Berkas cell
            $photoCol = $colIndex;
            $sheet->setCellValue($cellCoord($colIndex++, $rowNum), '');

            $sheet->getRowDimension($rowNum)->setRowHeight(60);

            $imagePath = null;
            $disk = 'public';

            if ($submission->umkm) {
                $fotoFile = $submission->umkm->filesOf('produk')->filter(fn($f) => $f->path)->first();
                if ($fotoFile) {
                    $disk = $fotoFile->disk();
                    $imagePath = $fotoFile->path;
                }
            }

            if (!$imagePath) {
                foreach ($submission->answers as $ans) {
                    $v = $ans->value;
                    if (is_string($v) && (str_contains($v, 'storage/') || str_contains($v, 'umkm/') || str_contains($v, 'submissions/'))) {
                        $imagePath = str_replace(asset('storage/'), '', $v);
                        $imagePath = ltrim(str_replace('/storage/', '', $imagePath), '/');
                        break;
                    }
                }
            }

            if ($imagePath) {
                $fullPath = $disk === 'public' ? storage_path('app/public/' . $imagePath) : storage_path('app/' . $imagePath);
                if (!file_exists($fullPath)) {
                    $fullPath = storage_path('app/' . $imagePath);
                }

                if (file_exists($fullPath)) {
                    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                        try {
                            $drawing = new Drawing();
                            $drawing->setName('Lampiran');
                            $drawing->setDescription('Lampiran Pendaftar');
                            $drawing->setPath($fullPath);
                            $drawing->setHeight(50);
                            $colLetter = Coordinate::stringFromColumnIndex($photoCol);
                            $drawing->setCoordinates("{$colLetter}{$rowNum}");
                            $drawing->setOffsetX(5);
                            $drawing->setOffsetY(5);
                            $drawing->setWorksheet($sheet);
                        } catch (\Exception $e) {
                            // Fallback
                        }
                    }
                }
            }

            $rowNum++;
        }

        // Auto size kolom
        for ($i = 1; $i <= count($headers); $i++) {
            $colLetter = Coordinate::stringFromColumnIndex($i);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $filename = 'pengajuan-event-' . \Illuminate\Support\Str::slug($this->eventForm->title) . '-' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
