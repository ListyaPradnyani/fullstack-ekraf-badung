<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $query = Article::query()
            ->with('author')
            ->published()
            ->lifo();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->whereRaw('LOWER(category) = ?', [strtolower($category)]);
        }

        $articles = $query->paginate(6)->withQueryString();

        $dbCategories = Article::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $fixedCategories = ['Berita', 'Kegiatan', 'Pengumuman'];
        $categories = collect($fixedCategories)
            ->merge($dbCategories)
            ->filter()
            ->unique(fn ($value) => strtolower(trim($value)))
            ->values();

        return view('articles.index', [
            'articles' => $articles,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function show(Article $article)
    {
        if (! $article->is_published && (! auth()->check() || ! auth()->user()->isAdmin())) {
            abort(404);
        }

        $article->increment('views_count');
        $article->load('author');

        $relatedArticles = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->lifo()
            ->take(3)
            ->get();

        return view('articles.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
