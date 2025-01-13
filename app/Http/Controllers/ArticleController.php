<?php

namespace App\Http\Controllers;

use App\Models\Article;


class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all()->map(function ($article) {
            return [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => route('blog.article' . $article->id),
                'image_url' => asset($article->image_url),
                'created_at' => $article->created_at->format('d/m/Y'),
                'datetime' => $article->created_at->toIso8601String(),
            ];
        });

        return view('blog.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        return view('blog.show', compact('article'));
    }
}
