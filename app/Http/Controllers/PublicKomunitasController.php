<?php

namespace App\Http\Controllers;

use App\Models\CommunityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicKomunitasController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_komunitas' => ['required', 'string', 'max:150'],
            'nama_pengurus' => ['required', 'string', 'max:150'],
            'no_wa' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'from_komunitas' => ['nullable'],
        ], [], [
            'nama_komunitas' => 'nama komunitas',
            'nama_pengurus' => 'nama pengurus / PIC',
            'no_wa' => 'nomor WhatsApp',
        ]);

        $slug = Str::slug($validated['nama_komunitas']);
        $known = collect(config('ekraf.komunitas', []))->first(function (array $item) use ($slug, $validated) {
            $name = $item['name'] ?? ($item['title'] ?? '');
            return ($item['slug'] ?? Str::slug($name)) === $slug
                || strcasecmp($name, $validated['nama_komunitas']) === 0;
        });
        if ($known) {
            $slug = $known['slug'] ?? Str::slug($known['name'] ?? $validated['nama_komunitas']);
        }

        CommunityRegistration::create([
            'nama_komunitas' => $validated['nama_komunitas'],
            'slug' => $slug ?: null,
            'nama_pengurus' => $validated['nama_pengurus'],
            'no_wa' => $validated['no_wa'],
            'email' => $validated['email'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => 'pending',
        ]);

        $redirect = url()->previous() ?: route('ekosistem.komunitas');
        if ($request->boolean('from_komunitas') && $slug) {
            $redirect = route('komunitas.show', $slug);
        }

        return redirect()->to($redirect . '#daftar-komunitas')
            ->with('ok', 'Pendaftaran komunitas berhasil dikirim. Terima kasih, data komunitas Anda sudah kami terima.');
    }
}
