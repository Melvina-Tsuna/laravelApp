<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProduitController extends Controller
{
    public function index(): View
    {
        $produits = Produit::with('user')->latest()->get();

        $stats = [
            'total' => $produits->count(),
            'with_user' => $produits->whereNotNull('user_id')->count(),
            'latest' => $produits->first(),
        ];

        return view('produits.index', compact('produits', 'stats'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('produits.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'user_id' => ['required', 'exists:users,id'],
            // 'name' => ['required', 'alpha_dash', 'unique:bases,name'],
            // 'description' => ['nullable', 'string', 'max:1000'],
            // 'user_id' => ['nullable', 'exists:users,id'],
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'user_id.required' => 'L\'utilisateur associe est obligatoire.',
            'user_id.exists' => 'L\'utilisateur selectionne est introuvable.',
        ]);

        $produit = Produit::create($validated);

        return redirect()
            ->route('produits.show', $produit)
            ->with('success', 'Le produit a ete cree avec succes.');
    }

    public function show(Produit $produit): View
    {
        $produit->load('user');

        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit): View
    {
        $users = User::orderBy('name')->get();

        return view('produits.edit', compact('produit', 'users'));
    }

    public function update(Request $request, Produit $produit): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'description' => ['required', 'string', 'min:10'],
            'user_id' => ['required', 'exists:users,id'],
            // 'name' => ['required', 'string', 'regex:/^[A-Za-z0-9\s-]+$/'],
            // 'description' => ['required', 'string', 'between:10,1000'],
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'user_id.required' => 'L\'utilisateur associe est obligatoire.',
            'user_id.exists' => 'L\'utilisateur selectionne est introuvable.',
        ]);

        $produit->update($validated);

        return redirect()
            ->route('produits.show', $produit)
            ->with('success', 'Le produit a ete modifie avec succes.');
    }

    public function destroy(Produit $produit): RedirectResponse
    {
        $produit->delete();

        return redirect()
            ->route('produits.index')
            ->with('success', 'Le produit a ete supprime avec succes.');
    }
}
