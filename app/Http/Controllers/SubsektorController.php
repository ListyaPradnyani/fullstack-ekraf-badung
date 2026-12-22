<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class SubsektorController extends Controller
{
    public function show(string $slug)
    {
        $all = collect(config('ekraf.subsektor', []));
        $index = $all->search(fn (array $item) => ($item['slug'] ?? Str::slug($item['name'])) === $slug);

        abort_unless($index !== false, 404);

        $subsektor = $all[$index];
        $prev = $index > 0 ? $all[$index - 1] : null;
        $next = $index < $all->count() - 1 ? $all[$index + 1] : null;

        return view('subsektor.show', compact('subsektor', 'prev', 'next'));
    }
}
