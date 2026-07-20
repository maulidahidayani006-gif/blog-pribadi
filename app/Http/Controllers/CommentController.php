<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'comment' => 'required|string|max:1000',
        ]);

        $article->comments()->create([
            'name' => $request->name,
            'comment' => $request->comment,
        ]);

        return redirect()->route('article.show', $article)->with('success', 'Komentar berhasil ditambahkan!');
    }
}