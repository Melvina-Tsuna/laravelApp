@extends('layouts.app')

@section('title', 'Modifier un article')

@section('content')
<div class="mb-4">
    <h1 class="h2 mb-1">Modifier un article</h1>
    <p class="text-secondary mb-0">Mets a jour les informations puis valide le formulaire.</p>
</div>

<x-base-form action="{{ route('articles.update', $article) }}" enctype="multipart/form-data" method="PUT" submit-label="Mettre a jour">

    {{-- Champ : Nom --}}
    <div class="mb-3">
        <label for="name" class="form-label">Nom article</label>
        <input
            type="text"
            class="form-control @error('name') is-invalid @enderror"
            id="name"
            name="name"
            value="{{ old('name', $article->name) }}"
            placeholder="Saisir le nom">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ : Description --}}
    <div class="mb-3">
        <label for="description" class="form-label">Description article</label>
        <textarea
            class="form-control @error('description') is-invalid @enderror"
            id="description"
            name="description"
            rows="6"
            placeholder="Saisir une description detaillee">{{ old('description', $article->description) }}</textarea>
        @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Champ : Utilisateur associe --}}
    <div class="mb-0">
        <label for="user_id" class="form-label">Utilisateur associe</label>
        <select class="form-select @error('user_id') is-invalid @enderror" id="user_id" name="user_id">
            <option value="">Selectionner un utilisateur</option>
            @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected(old('user_id', $article->user_id) == $user->id)>
                {{ $user->name }} &mdash; {{ $user->email }}
            </option>
            @endforeach
        </select>
        @error('user_id')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label for="fichier" class="form-label">Fichier (optionnel)</label>
        <input
            type="file"
            class="form-control @error('fichier') is-invalid @enderror"
            id="fichier"
            name="fichier"
            accept=".pdf,.jpg,.png">
        @error('fichier')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</x-base-form>
@endsection