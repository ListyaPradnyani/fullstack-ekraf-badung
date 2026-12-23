<?php

namespace App\Http\Controllers;

use App\Models\UmkmFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Menyajikan berkas privat (KTP, NIB, legalitas) hanya untuk pemilik & admin. */
class FileController extends Controller
{
    public function show(Request $request, UmkmFile $file)
    {
        $user = $request->user();

        // Foto produk bersifat publik; berkas privat (KTP, NIB, legalitas) hanya untuk admin & pemilik
        if ($file->jenis !== 'produk') {
            abort_unless($user && ($user->isAdmin() || ($file->umkm && $file->umkm->user_id === $user->id)), 403);
        }

        if (! $file->path) {
            $url = $file->url;
            if (! $url) {
                abort(404);
            }
            if (preg_match('#^https?://#i', $url)) {
                abort_unless(filter_var($url, FILTER_VALIDATE_URL) !== false, 404);
                return redirect()->away($url);
            }
            abort_unless(! str_starts_with($url, '//') && ! str_contains($url, '..'), 404);
            return redirect()->to(asset(ltrim($url, '/')));
        }
        
        $diskName = $file->disk();
        if (! Storage::disk($diskName)->exists($file->path)) {
            // Cek fallback jika tersimpan di disk public atau sebaliknya
            if ($diskName === 'local' && Storage::disk('public')->exists($file->path)) {
                return Storage::disk('public')->response($file->path, $file->nama_asli);
            }
            if ($diskName === 'public' && Storage::disk('local')->exists($file->path)) {
                return Storage::disk('local')->response($file->path, $file->nama_asli);
            }
            abort(404);
        }

        return Storage::disk($diskName)->response($file->path, $file->nama_asli);
    }
}
