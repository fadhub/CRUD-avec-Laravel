<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use Illuminate\Support\Facades\Gate;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with('user')  // Chargez les relations si nécessaire
                      ->latest('id')
                      ->paginate(5);
    
        return view('articles.index', compact('articles'));
    }
    
    /**
     * Display the specified article.
     */
    public function show(Article $article): View
    {
        return view('articles.show', compact('article'));
    }

    public function create(): View
    {
        return view('articles.create');
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $user = auth()->user();

        // Créer l'article avec l'ID de l'utilisateur connecté
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']);
        $data['user_id'] = $user->id;
        
        $article = Article::create($data);

        return redirect()->route('articles.index')
            ->with('status', '✅ Article créé avec succès.');
    }

    public function edit(Article $article): View
    {
        return view('articles.edit', compact('article'));
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        // Vérifier si l'utilisateur est l'auteur ou un administrateur
        if (!auth()->check() || (auth()->user()->id !== $article->user_id && !auth()->user()->is_admin)) {
            abort(403, 'Accès non autorisé');
        }

        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $article->update($data);

        return redirect()->route('articles.index')
            ->with('status', '✏️ Article mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        // Vérifier si l'utilisateur est l'auteur ou un administrateur
        if (!auth()->check() || (auth()->user()->id !== $article->user_id && !auth()->user()->is_admin)) {
            abort(403, 'Accès non autorisé');
        }

        // Supprimer l'article
        $article->delete();
        return redirect()->route('articles.index')
            ->with('status', '🗑️ Article supprimé.');
    }
}
