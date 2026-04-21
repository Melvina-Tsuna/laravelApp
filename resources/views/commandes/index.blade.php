@extends('layouts.app')

@section('title', 'Liste des commandes')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Liste des commandes</h1>
        <p class="text-secondary mb-0">Tableau principal et cadres de synthese pour reutiliser rapidement ce template.</p>
    </div>
    <a href="{{ route('commandes.create') }}" class="btn btn-primary">Nouvelle commande</a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card stat-card-primary h-100">
            <div class="card-body">
                <span class="text-uppercase small fw-semibold">Total</span>
                <div class="display-6 fw-bold mt-2">{{ $stats['total'] }}</div>
                <p class="mb-0 text-secondary">Nombre total de commandes crees.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card stat-card-accent h-100">
            <div class="card-body">
                <span class="text-uppercase small fw-semibold">Relations actives</span>
                <div class="display-6 fw-bold mt-2">{{ $stats['with_user'] }}</div>
                <p class="mb-0 text-secondary">Commandes relies a un utilisateur.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm stat-card stat-card-light h-100">
            <div class="card-body">
                <span class="text-uppercase small fw-semibold">Dernier enregistrement</span>
                <div class="h4 fw-bold mt-2">{{ $stats['latest']?->name ?? 'Aucun' }}</div>
                <p class="mb-0 text-secondary">Le plus recent element enregistre.</p>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Utilisateur</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($commandes as $commande)
                    <tr>
                        <td>{{ $commande->id }}</td>
                        <td class="fw-semibold">{{ $commande->name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($commande->description, 80) }}</td>
                        <td>{{ $commande->user?->name ?? 'Non defini' }}</td>
                        <td>{{ $commande->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex justify-content-end gap-2 flex-wrap">
                                <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">Voir</a>
                                <a href="{{ route('commandes.edit', $commande) }}" class="btn btn-sm btn-outline-secondary">Modifier</a>
                                <form method="POST" action="{{ route('commandes.destroy', $commande) }}" onsubmit="return confirm('Supprimer cette commande ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-secondary mb-3">Aucune commande n'est disponible pour le moment.</div>
                            <a href="{{ route('commandes.create') }}" class="btn btn-primary btn-sm">Creer la premiere commande</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection