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

    public function export(Request $request)
    {
        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 untuk Excel

            // Header kolom manusiawi dalam Bahasa Indonesia
            $headers = [
                'No',
                'Nama Brand / UMKM',
                'Subsektor',
                'Nama Pemilik',
                'Kecamatan',
                'No. WhatsApp',
                'Alamat Usaha',
                'Status Validasi',
                'Riwayat Event Diikuti',
                'NIB / Legalitas',
                'Tanggal Daftar',
            ];
            fputcsv($out, $headers);

            $no = 1;
            $this->filtered($request)->chunk(200, function ($rows) use ($out, &$no) {
                foreach ($rows as $u) {
                    // Ambil NIB dari relasi file atau teks
                    $nibFiles = $u->relationLoaded('files') ? $u->files->where('jenis', 'nib') : $u->filesOf('nib');
                    $nibText = $nibFiles->isNotEmpty() ? ($nibFiles->first()->nama_asli ?: 'Ada') : '-';

                    // Format no wa agar angka 0 di depan tidak hilang di Excel (diawali tab atau kutip)
                    $waFormatted = $u->no_wa ? "\t" . (string) $u->no_wa : '-';

                    // Bersihkan enter / newline pada alamat & cerita
                    $alamatClean = trim(preg_replace('/\s+/', ' ', (string) $u->alamat));
                    $statusLabel = $u->statusLabel();
                    $riwayat = $u->hasParticipatedInEvent() ? collect($u->eventParticipationHistory())->pluck('event')->join(', ') : '-';
                    $tglDaftar = $u->submitted_at ? $u->submitted_at->format('Y-m-d H:i') : '-';

                    $baris = [
                        $no++,
                        (string) $u->nama_brand,
                        (string) $u->kategori,
                        (string) $u->nama_pelaku,
                        (string) $u->kecamatan,
                        $waFormatted,
                        $alamatClean,
                        $statusLabel,
                        $riwayat,
                        $nibText,
                        $tglDaftar,
                    ];
                    fputcsv($out, $baris);
                }
            });
            fclose($out);
        }, 'data-umkm-ekraf-badung-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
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
