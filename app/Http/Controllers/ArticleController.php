<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        $articles = Article::with('user')->latest()->get();

        $stats = [
            'total' => $articles->count(),
            'with_user' => $articles->whereNotNull('user_id')->count(),
            'latest' => $articles->first(),
        ];

        return view('articles.index', compact('articles', 'stats'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('articles.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'user_id'     => ['required', 'exists:users,id'],

            // Validation du fichier
            'fichier' => ['nullable', 'file', 'max:2048'],           // max 2 Mo
            // 'fichier' => ['nullable', 'image', 'max:1024'],        // images uniquement
            // 'fichier' => ['nullable', 'mimes:pdf,docx', 'max:4096'], // PDF ou Word
        ]);

        // Traitement du fichier si présent
        if ($request->hasFile('fichier')) {
            // Stocke dans storage/app/public/uploads/
            // Retourne le chemin relatif : "uploads/abc123.pdf"
            $validated['fichier'] = $request->file('fichier')->store('uploads', 'public');
        }

        $item = Article::create($validated);

        return redirect()
            ->route('articles.show', $item)
            ->with('success', 'Élément créé avec succès.');
    }

    public function show(Article $article): View
    {
        $article->load('user');

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article): View
    {
        $users = User::orderBy('name')->get();

        return view('articles.edit', compact('article', 'users'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'user_id'     => ['required', 'exists:users,id'],
            'fichier'     => ['nullable', 'file', 'max:2048'],
        ]);

        if ($request->hasFile('fichier')) {
            // Supprime l'ancien fichier s'il existe
            if ($article->fichier) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($article->fichier);
            }

            $validated['fichier'] = $request->file('fichier')->store('uploads', 'public');
        }

        $article->update($validated);

        return redirect()
            ->route('articles.show', $article)
            ->with('success', 'Élément modifié avec succès.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'L\'element a ete supprime avec succes.');
    }
}
