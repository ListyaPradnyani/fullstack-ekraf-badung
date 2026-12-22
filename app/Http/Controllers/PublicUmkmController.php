<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\MengelolaBerkasUmkm;
use App\Http\Requests\PublicUmkmRequest;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Menerima form UMKM dari landing page; tamu otomatis dibuatkan akun lalu langsung masuk. */
class PublicUmkmController extends Controller
{
    use MengelolaBerkasUmkm;

    public function store(PublicUmkmRequest $request)
    {
        $user = $request->user();
        $baruLogin = $user === null;

        $data = $request->dataUmkm();
        $data['legalitas'] = $this->legalitasLengkap($request, $data['legalitas']);
        $data['status'] = 'pending';
        $data['submitted_at'] = now();

        $umkm = DB::transaction(function () use ($request, $data, &$user) {
            $user ??= User::create([
                'name' => $request->input('nama_pelaku'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'role' => 'user',
            ]);
            $umkm = Umkm::create($data + ['user_id' => $user->id]);
            $this->simpanBerkas($umkm, $request);

            return $umkm;
        });

        if ($baruLogin) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        $pesan = "Terima kasih! Data \"{$umkm->nama_brand}\" terkirim dan menunggu kurasi admin. ".
            ($baruLogin ? 'Akunmu sudah dibuat dan kamu sudah masuk.' : '');

        $referer = $request->headers->get('referer') ?: '';
        if ($request->boolean('from_subsektor') || Str::contains($referer, '/subsektor/')) {
            $slug = Str::slug(Umkm::normalisasiKategori($umkm->kategori, $umkm->produk, $umkm->nama_brand));
            $valid = collect(config('ekraf.subsektor', []))
                ->contains(fn (array $item) => ($item['slug'] ?? Str::slug($item['name'])) === $slug);

            if ($valid) {
                return redirect()->to(route('subsektor.show', $slug) . '#daftar-umkm')->with('ok', $pesan);
            }
        }

        return redirect()->route($user->isAdmin() ? 'admin.umkm.index' : 'umkm.index')->with('ok', $pesan);
    }
}
