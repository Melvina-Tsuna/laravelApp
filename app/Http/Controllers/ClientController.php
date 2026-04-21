<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::with('user')->latest()->get();

        $stats = [
            'total' => $clients->count(),
            'with_user' => $clients->whereNotNull('user_id')->count(),
            'latest' => $clients->first(),
        ];

        return view('clients.index', compact('clients', 'stats'));
    }

    public function create(): View
    {
        $users = User::orderBy('name')->get();

        return view('clients.create', compact('users'));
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

        $client = Client::create($validated);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Le client a ete cree avec succes.');
    }

    public function show(Client $client): View
    {
        $client->load('user');

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        $users = User::orderBy('name')->get();

        return view('clients.edit', compact('client', 'users'));
    }

    public function update(Request $request, Client $client): RedirectResponse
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

        $client->update($validated);

        return redirect()
            ->route('clients.show', $client)
            ->with('success', 'Le client a ete modifie avec succes.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return redirect()
            ->route('clients.index')
            ->with('success', 'Le client a ete supprime avec succes.');
    }
}
