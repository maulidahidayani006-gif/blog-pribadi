<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('status', 'published')->with(['user', 'category'])->latest();

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $articles = $query->paginate(6)->appends($request->query());
        $categories = Category::all();

        return view('home', compact('articles', 'categories'));
    }

    public function show(Article $article)
    {
        abort_unless($article->status === 'published', 404);

        return view('articles.show', compact('article'));
    }
}