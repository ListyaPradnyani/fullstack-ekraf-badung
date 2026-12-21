<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stat = [
            'total' => Umkm::count(),
            'pending' => Umkm::where('status', 'pending')->count(),
            'approved' => Umkm::where('status', 'approved')->count(),
            'rejected' => Umkm::where('status', 'rejected')->count(),
            'users' => User::where('role', 'user')->count(),
            'total_users' => User::count(),
            'internal_users' => User::whereIn('role', User::INTERNAL_ROLES)->count(),
        ];
        $perKecamatan = Umkm::selectRaw('kecamatan, count(*) as total')->groupBy('kecamatan')
            ->pluck('total', 'kecamatan');
        $terbaru = Umkm::where('status', 'pending')->latest('submitted_at')->limit(6)->get();
        $penggunaTerbaru = User::withCount('umkms')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stat', 'perKecamatan', 'terbaru', 'penggunaTerbaru'));
    }

    private function filtered(Request $request): Builder
    {
        return Umkm::query()->with(['user', 'files', 'formSubmissions.form.agenda', 'formSubmissions.agenda'])
            ->when($request->q, function ($q, $s) {
                $q->where(fn ($w) => $w->where('nama_brand', 'like', "%{$s}%")
                    ->orWhere('nama_pelaku', 'like', "%{$s}%")
                    ->orWhere('no_wa', 'like', "%{$s}%")
                    ->orWhere('kategori', 'like', "%{$s}%"));
            })
            ->when($request->kecamatan, fn ($q, $v) => $q->where('kecamatan', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($request->event, function ($q, $event) {
                $q->whereHas('formSubmissions', function ($sub) use ($event) {
                    $sub->whereHas('agenda', fn ($a) => $a->where('nama', 'like', "%{$event}%"))
                        ->orWhereHas('form', function ($f) use ($event) {
                            $f->where('title', 'like', "%{$event}%")
                                ->orWhereHas('agenda', fn ($a) => $a->where('nama', 'like', "%{$event}%"));
                        });
                });
            })
            ->latest('submitted_at')->latest('id');
    }

    public function umkm(Request $request)
    {
        $umkms = $this->filtered($request)->paginate(18)->withQueryString();
        $statusCounts = [
            'all' => Umkm::count(),
            'approved' => Umkm::where('status', 'approved')->count(),
            'pending' => Umkm::where('status', 'pending')->count(),
            'rejected' => Umkm::where('status', 'rejected')->count(),
        ];

        return view('admin.umkm', compact('umkms', 'statusCounts'));
    }

    public function bulk(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
            'aksi' => ['required', Rule::in(['approved', 'rejected', 'pending', 'hapus'])],
        ], [
            'ids.required' => 'Pilih minimal satu UMKM.',
            'aksi.required' => 'Pilih aksi.',
        ]);

        $items = Umkm::with('files')->whereIn('id', $data['ids'])->get();
        if ($data['aksi'] === 'hapus') {
            $items->each->delete();
            $pesan = $items->count().' UMKM dihapus.';
        } else {
            Umkm::whereIn('id', $items->pluck('id'))->update(['status' => $data['aksi']]);
            $pesan = $items->count().' UMKM diubah menjadi "'.Umkm::STATUSES[$data['aksi']].'".';
        }

        return back()->with('ok', $pesan);
    }

    public function exportExcel(Request $request)
    {
        $umkms = $this->filtered($request)->with('files')->get();
        return new \App\Exports\UmkmExcelExport($request, $umkms);
    }

    public function importTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import UMKM');

        $headers = [
            'Nama Pelaku',
            'Nama Brand',
            'Kecamatan',
            'No. WhatsApp',
            'Alamat Usaha',
            'Jam Operasional',
            'Media Sosial',
            'Produk yang Diajukan',
            'Cerita Usaha',
            'Subsektor (Kategori)',
            'Status (pending/approved/rejected)',
        ];

        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
        $sheet->getStyle('A1:K1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A1:K1')->getFill()->getStartColor()->setARGB('D9E1F2');

        // Contoh baris data dummy
        $sheet->fromArray([
            'Wayan Sudana',
            'Kopi Kintamani Bali',
            'Kuta',
            '081234567890',
            'Jl. Raya Kuta No. 12',
            '08.00 - 22.00',
            '@kopibali',
            'Kopi Bubuk Arabika',
            'Usaha kopi lokal khas Bali yang berdiri sejak 2018.',
            'Kuliner',
            'approved',
        ], null, 'A2');

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'template-import-umkm.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ], [
            'file.required' => 'Berkas Excel / CSV wajib diunggah.',
            'file.mimes' => 'Format berkas harus .xlsx atau .csv.',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();

        try {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($path);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
        } catch (\Exception $e) {
            return back()->withErrors(['file' => 'Gagal membaca berkas Excel: ' . $e->getMessage()]);
        }

        if (count($rows) <= 1) {
            return back()->withErrors(['file' => 'Berkas Excel kosong atau tidak memiliki baris data.']);
        }

        $headerSkipped = false;
        $importedCount = 0;
        $duplicateCount = 0;

        foreach ($rows as $index => $row) {
            // Lewati baris pertama (header)
            if (!$headerSkipped) {
                $headerSkipped = true;
                continue;
            }

            // Ambil kolom sesuai urutan template
            $namaPelaku = trim($row['A'] ?? '');
            $namaBrand = trim($row['B'] ?? '');
            $kecamatan = trim($row['C'] ?? '');
            $noWa = trim($row['D'] ?? '');
            $alamat = trim($row['E'] ?? '');
            $jamBuka = trim($row['F'] ?? '');
            $mediaSosial = trim($row['G'] ?? '');
            $produk = trim($row['H'] ?? '');
            $ceritaUsaha = trim($row['I'] ?? '');
            $kategori = trim($row['J'] ?? '');
            $status = strtolower(trim($row['K'] ?? 'pending'));

            // Abaikan baris kosong total
            if (!$namaPelaku && !$namaBrand) {
                continue;
            }

            if (!in_array($status, ['pending', 'approved', 'rejected'])) {
                $status = 'pending';
            }

            // Cek duplikasi berdasarkan kesamaan nama_brand (case-insensitive)
            $exists = Umkm::whereRaw('LOWER(nama_brand) = ?', [strtolower($namaBrand)])->exists();
            if ($exists) {
                $duplicateCount++;
                continue;
            }

            Umkm::create([
                'user_id' => auth()->id(),
                'nama_pelaku' => $namaPelaku ?: 'Pelaku Usaha',
                'nama_brand' => $namaBrand ?: 'Brand UMKM',
                'kecamatan' => $kecamatan ?: null,
                'no_wa' => $noWa ?: null,
                'alamat' => $alamat ?: null,
                'jam_buka' => $jamBuka ?: null,
                'media_sosial' => $mediaSosial ?: null,
                'produk' => $produk ?: null,
                'cerita_usaha' => $ceritaUsaha ?: null,
                'kategori' => $kategori ?: null,
                'status' => $status,
                'submitted_at' => now(),
                'setuju_data' => true,
                'tampilkan_kontak' => true,
            ]);

            $importedCount++;
        }

        $msg = "Berhasil mengimpor {$importedCount} data UMKM.";
        if ($duplicateCount > 0) {
            $msg .= " {$duplicateCount} data dilewati karena duplikat brand.";
        }

        return back()->with('ok', $msg);
    }

    public function approve(Request $request, Umkm $umkm)
    {
        $umkm->update([
            'status' => 'approved',
            'catatan_admin' => null,
        ]);

        return back()->with('ok', "UMKM \"{$umkm->nama_brand}\" berhasil disetujui dan dipublikasikan.");
    }

    public function reject(Request $request, Umkm $umkm)
    {
        $data = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
        ]);

        $umkm->update([
            'status' => 'rejected',
            'catatan_admin' => $data['catatan_admin'],
        ]);

        return back()->with('ok', "UMKM \"{$umkm->nama_brand}\" ditolak.");
    }

    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(['role' => ['required', Rule::in(['user', 'admin'])]]);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['role' => 'Kamu tidak bisa mengubah role akunmu sendiri.']);
        }
        $user->update($data);

        return back()->with('ok', "Role {$user->name} diubah menjadi {$data['role']}.");
    }
}
