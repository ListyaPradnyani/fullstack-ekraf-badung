<?php

namespace App\Exports;

use App\Models\Umkm;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UmkmExcelExport implements Responsable
{
    protected $request;
    protected $umkms;

    public function __construct($request, $umkms)
    {
        $this->request = $request;
        $this->umkms = $umkms;
    }

    public function toResponse($request): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data UMKM Lengkap');

        // Header kolom lengkap mencakup seluruh field Detail UMKM & File
        $headers = [
            'No',
            'Nama Brand / UMKM',
            'Subsektor (Kategori)',
            'Nama Pemilik',
            'Kecamatan',
            'No. WhatsApp',
            'Email Akun Terkait',
            'Alamat Usaha',
            'Jam Operasional',
            'Media Sosial',
            'Produk yang Diajukan',
            'Cerita Usaha',
            'Legalitas (Detail)',
            'Kesiapan Stand & Komitmen',
            'Persetujuan Data',
            'Izin Tampil Kontak',
            'Status Validasi',
            'Catatan Admin / Kurator',
            'Riwayat Event Diikuti',
            'Tanggal Daftar',
            'Foto Produk',
            'KTP Pelaku',
            'NIB / Berkas Berusaha',
            'Sertifikat Legalitas Pendukung',
        ];

        $sheet->fromArray($headers, null, 'A1');

        // Styling Header (A1 sampai X1)
        $sheet->getStyle('A1:X1')->getFont()->setBold(true);
        $sheet->getStyle('A1:X1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1:X1')->getFill()->getStartColor()->setARGB('E2EFDA');

        $rowNum = 2;
        $no = 1;

        foreach ($this->umkms as $u) {
            $alamatClean = trim(preg_replace('/\s+/', ' ', (string) $u->alamat));
            $ceritaClean = trim(preg_replace('/\s+/', ' ', (string) $u->cerita_usaha));
            $catatanClean = trim(preg_replace('/\s+/', ' ', (string) $u->catatan_admin));

            $legalitasText = is_array($u->legalitas) ? implode(', ', $u->legalitas) : (string) $u->legalitas;
            $kesiapanText = is_array($u->kesiapan) ? implode(', ', $u->kesiapan) : (string) $u->kesiapan;

            $statusLabel = $u->statusLabel();
            $riwayat = $u->hasParticipatedInEvent() ? collect($u->eventParticipationHistory())->pluck('event')->join(', ') : '-';
            $tglDaftar = $u->submitted_at ? $u->submitted_at->format('Y-m-d H:i') : '-';
            $userEmail = $u->user?->email ?? '-';

            $colIdx = 1;
            $cellCoord = fn($c, $r) => Coordinate::stringFromColumnIndex($c) . $r;

            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $no++);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->nama_brand);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->kategori);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->nama_pelaku);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->kecamatan);

            // No WhatsApp explicit string
            $sheet->setCellValueExplicit($cellCoord($colIdx++, $rowNum), (string) ($u->no_wa ?: '-'), DataType::TYPE_STRING);

            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $userEmail);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $alamatClean);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->jam_buka);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->media_sosial);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), (string) $u->produk);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $ceritaClean);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $legalitasText);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $kesiapanText);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $u->setuju_data ? 'Ya' : 'Tidak');
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $u->tampilkan_kontak ? 'Ya' : 'Tidak');
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $statusLabel);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $catatanClean);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $riwayat);
            $sheet->setCellValue($cellCoord($colIdx++, $rowNum), $tglDaftar);

            // Kolom Gambar/File: U (Produk), V (KTP), W (NIB), X (Legalitas)
            $produkColIdx = $colIdx++;
            $sheet->setCellValue($cellCoord($produkColIdx, $rowNum), '');

            $ktpColIdx = $colIdx++;
            $sheet->setCellValue($cellCoord($ktpColIdx, $rowNum), '');

            $nibColIdx = $colIdx++;
            $sheet->setCellValue($cellCoord($nibColIdx, $rowNum), '');

            $legalColIdx = $colIdx++;
            $sheet->setCellValue($cellCoord($legalColIdx, $rowNum), '');

            // Aktifkan wrapText untuk kolom teks panjang (Alamat, Cerita Usaha, Catatan Admin)
            $sheet->getStyle("H{$rowNum}")->getAlignment()->setWrapText(true);
            $sheet->getStyle("L{$rowNum}")->getAlignment()->setWrapText(true);
            $sheet->getStyle("R{$rowNum}")->getAlignment()->setWrapText(true);

            // Atur tinggi baris (65 pt untuk ruang gambar)
            $sheet->getRowDimension($rowNum)->setRowHeight(65);

            // Helper untuk embed file dari jenis tertentu dengan mengecek semua kemungkinan path filesystem Laravel 11/12
            $embedFileToCell = function ($jenis, $targetColLetter) use ($u, $sheet, $rowNum) {
                $files = $u->relationLoaded('files') ? $u->files->where('jenis', $jenis) : $u->filesOf($jenis);
                $file = $files->filter(fn($f) => $f->path)->first();

                if ($file) {
                    $possiblePaths = [
                        storage_path('app/private/' . $file->path),
                        storage_path('app/local/' . $file->path),
                        storage_path('app/public/' . $file->path),
                        storage_path('app/' . $file->path),
                    ];

                    try {
                        $possiblePaths[] = Storage::disk('local')->path($file->path);
                    } catch (\Exception $e) {}

                    try {
                        $possiblePaths[] = Storage::disk('public')->path($file->path);
                    } catch (\Exception $e) {}

                    $fullPath = null;
                    foreach ($possiblePaths as $p) {
                        if ($p && file_exists($p)) {
                            $fullPath = $p;
                            break;
                        }
                    }

                    if ($fullPath && file_exists($fullPath)) {
                        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                            try {
                                $drawing = new Drawing();
                                $drawing->setName(ucfirst($jenis));
                                $drawing->setDescription($u->nama_brand . ' - ' . $jenis);
                                $drawing->setPath($fullPath);
                                $drawing->setHeight(50);
                                $drawing->setCoordinates("{$targetColLetter}{$rowNum}");
                                $drawing->setOffsetX(3);
                                $drawing->setOffsetY(3);
                                $drawing->setWorksheet($sheet);
                            } catch (\Exception $e) {
                                // Fallback jika drawing gagal
                            }
                        } elseif ($ext === 'pdf') {
                            $sheet->setCellValue("{$targetColLetter}{$rowNum}", '[PDF] ' . ($file->nama_asli ?: basename($file->path)));
                        } else {
                            $sheet->setCellValue("{$targetColLetter}{$rowNum}", '[File] ' . ($file->nama_asli ?: basename($file->path)));
                        }
                    }
                }
            };

            // Embed Masing-masing Kategori File
            $embedFileToCell('produk', 'U');
            $embedFileToCell('ktp', 'V');
            $embedFileToCell('nib', 'W');
            $embedFileToCell('legalitas', 'X');

            $rowNum++;
        }

        // Auto-size kolom teks A sampai T
        foreach (range('A', 'T') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        foreach (['U', 'V', 'W', 'X'] as $col) {
            $sheet->getColumnDimension($col)->setWidth(22);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'data-umkm-lengkap-' . date('Y-m-d-His') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
