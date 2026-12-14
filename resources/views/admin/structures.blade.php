@extends('layouts.app')

@section('titre', 'Structures')

@section('contenu')
<h1 class="titre-section h3 mb-1">Structures de santé</h1>
<p class="text-muted mb-4">
    Valider une structure lui permet de publier des demandes. Suspendre la bloque immédiatement.
</p>

<div class="carte p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Structure</th>
                    <th>Type</th>
                    <th>Ville</th>
                    <th>Référent</th>
                    <th>Statut</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($structures as $structure)
                    <tr>
                        <td class="fw-semibold">{{ $structure->nom }}</td>
                        <td class="text-capitalize">{{ $structure->type }}</td>
                        <td>{{ $structure->ville?->nom }}</td>
                        <td>
                            {{ $structure->utilisateur?->name }}
                            <div class="small text-muted">{{ $structure->contact }}</div>
                        </td>
                        <td>
                            @if ($structure->statut === 'valide')
                                <span class="badge bg-success">validée</span>
                            @elseif ($structure->statut === 'suspendu')
                                <span class="badge bg-secondary">suspendue</span>
                            @else
                                <span class="badge bg-warning text-dark">en attente</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($structure->statut !== 'valide')
                                <form method="POST" action="{{ route('admin.structures.valider', $structure) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-sanglien">Valider</button>
                                </form>
                            @endif
                            @if ($structure->statut !== 'suspendu')
                                <form method="POST" action="{{ route('admin.structures.suspendre', $structure) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Suspendre</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Aucune structure enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
