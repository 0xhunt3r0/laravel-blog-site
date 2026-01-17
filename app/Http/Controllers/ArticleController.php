<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
class ArticleController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $articles = Article::with('user')->latest()->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required',
        ]);

        Article::create($request->only('titre', 'contenu') + ['user_id' => Auth::id()]);

        return redirect()->route('articles.index')->with('success', 'Article créé !');
    }

    public function show(Article $article)
    {
        $article->load('comments.user');
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required',
        ]);

        $article->update($request->only('titre', 'contenu'));

        return redirect()->route('articles.index')->with('success', 'Article mis à jour !');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);
        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article supprimé !');
    }
}