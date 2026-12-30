<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('is_published', true)->with('author');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title_en', 'like', "%{$search}%")
                  ->orWhere('title_bn', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        $articles = $query->latest()->paginate(9)->withQueryString();
        $categories = Article::select('category')->distinct()->pluck('category');

        return view('articles.index', compact('articles', 'categories'));
    }

    public function show($id)
    {
        $article = Article::where('is_published', true)->with('author')->findOrFail($id);
        $article->increment('views_count');

        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }

    public function downloadGuide($id)
    {
        $article = Article::where('is_published', true)->findOrFail($id);

        if (!$article->guide_file || !Storage::disk('public')->exists($article->guide_file)) {
            return back()->with('error', app()->getLocale() === 'bn' ? 'গাইড ফাইলটি পাওয়া যাচ্ছে না।' : 'Guide file is not available for download.');
        }

        return Storage::disk('public')->download($article->guide_file);
    }
}
