<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\UmkmFormField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KomunitasController extends Controller
{
    public function show(string $slug)
    {
        $community = Community::query()
            ->where('status', 'published')
            ->where('slug', $slug)
            ->firstOrFail();

        $all = Community::query()
            ->where('status', 'published')
            ->orderBy('name')
            ->get();

        $index = $all->search(fn($c) => $c->slug === $slug);
        $prevItem = $index > 0 ? $all[$index - 1] : null;
        $nextItem = $index < $all->count() - 1 ? $all[$index + 1] : null;

        $formFields = UmkmFormField::query()
            ->where('form_type', 'komunitas')
            ->where('community_id', $community->id)
            ->active()
            ->ordered()
            ->get();

        // Mapping ke format array yang diharapkan oleh resources/views/komunitas/show.blade.php
        $komunitas = [
            'name' => $community->name,
            'slug' => $community->slug,
            'ringkasan' => $community->description,
            'desc' => $community->about ?: $community->description,
            'fokus' => $community->focus_points ?? [],
            'ico' => '<i class="bi bi-people-fill"></i>',
        ];

        $prev = $prevItem ? ['name' => $prevItem->name, 'slug' => $prevItem->slug] : null;
        $next = $nextItem ? ['name' => $nextItem->name, 'slug' => $nextItem->slug] : null;

        return view('komunitas.show', compact('komunitas', 'community', 'formFields', 'prev', 'next'));
    }
}
