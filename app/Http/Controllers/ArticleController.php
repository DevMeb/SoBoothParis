<?php

namespace App\Http\Controllers;

use App\Models\Article;


class ArticleController extends Controller
{
    public function index() {
        return view('blog.index', [ 'articles' => Article::all() ]);
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        return view('blog.show', compact('article'));
    }
}
