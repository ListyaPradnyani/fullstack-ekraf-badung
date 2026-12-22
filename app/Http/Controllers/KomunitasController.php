<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class KomunitasController extends Controller
{
    public function show(string $slug)
    {
        $all = collect(config('ekraf.komunitas', []));
        $index = $all->search(function (array $item) use ($slug) {
            $name = $item['name'] ?? ($item['title'] ?? '');

            return ($item['slug'] ?? Str::slug($name)) === $slug;
        });

        abort_unless($index !== false, 404);

        $komunitas = $all[$index];
        $prev = $index > 0 ? $all[$index - 1] : null;
        $next = $index < $all->count() - 1 ? $all[$index + 1] : null;

        return view('komunitas.show', compact('komunitas', 'prev', 'next'));
    }
}
