<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommandeController extends Controller
{
    public function index(): View
    {
        $commandes = Commande::with('user')->latest()->get();

        $stats = [
            'total' => $commandes->count(),
            'with_user' => $commandes->whereNotNull('user_id')->count(),
            'latest' => $commandes->first(),
        ];

        return view('commandes.index', compact('commandes', 'stats'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('commandes.create', compact('users'));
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

        $commande = Commande::create($validated);

        return redirect()
            ->route('commandes.show', $commande)
            ->with('success', 'La commande a ete cree avec succes.');
    }

    public function show(Commande $commande): View
    {
        $commande->load('user');

        return view('commandes.show', compact('commande'));
    }

    public function edit(Commande $commande): View
    {
        $users = User::orderBy('name')->get();

        return view('commandes.edit', compact('commande', 'users'));
    }

    public function update(Request $request, Commande $commande): RedirectResponse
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

        $commande->update($validated);

        return redirect()
            ->route('commandes.show', $commande)
            ->with('success', 'La commande a ete modifiee avec succes.');
    }

    public function destroy(Commande $commande): RedirectResponse
    {
        $commande->delete();

        return redirect()
            ->route('commandes.index')
            ->with('success', 'La commande a ete supprimee avec succes.');
    }
}
