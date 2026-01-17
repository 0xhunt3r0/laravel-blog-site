<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $request->validate([
            'contenu' => 'required|string',
        ]);

        Comment::create([
            'contenu' => $request->contenu,
            'article_id' => $article->id,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Commentaire ajouté !');
    }
}