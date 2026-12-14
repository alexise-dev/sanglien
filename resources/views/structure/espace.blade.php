@extends('layouts.app')

@section('titre', 'Espace structure')

@section('contenu')
@php
    $peutPublier = $utilisateur->estAdmin() || $utilisateur->role === 'operateur' || $structure?->estValide();
@endphp

<div class="row justify-content-center">
    <div class="col-lg-9">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
            <div>
                <h1 class="titre-section h3 mb-1">
                    {{ $structure?->nom ?? $utilisateur->name }}
                </h1>
                <p class="text-muted mb-0">
                    @if ($structure)
                        {{ ucfirst($structure->type) }} · {{ $structure->ville?->nom }}
                        · référent {{ $utilisateur->name }}
                    @else
                        Compte {{ $utilisateur->role }}
                    @endif
                </p>
            </div>
            @if ($peutPublier)
                <a href="{{ route('publications.creer') }}" class="btn btn-sanglien">Nouvelle publication</a>
            @endif
        </div>

        @if ($structure && $structure->statut === 'en_attente')
            <div class="alert alert-warning">
                Ton compte est <strong>en attente de validation</strong>. Un administrateur doit le valider
                avant que tu puisses publier une demande.
            </div>
        @elseif ($structure && $structure->statut === 'suspendu')
            <div class="alert alert-danger">
                Ton compte est <strong>suspendu</strong>. Contacte l'administrateur de la plateforme.
            </div>
        @endif

        <div class="carte p-4">
            <h2 class="h6 text-uppercase text-muted mb-3">Mes publications</h2>

            @if ($publications->isEmpty())
                <p class="text-muted mb-0">Aucune publication pour le moment.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Groupe</th>
                                <th>Ville</th>
                                <th>Réponses</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($publications as $publication)
                                <tr>
                                    <td class="small">{{ $publication->libelleType() }}</td>
                                    <td>{{ $publication->groupe?->libelle ?? '—' }}</td>
                                    <td>{{ $publication->ville?->nom }}</td>
                                    <td>{{ $publication->reponses_count }}</td>
                                    <td>
                                        @if ($publication->estOuverte())
                                            <span class="badge bg-success">ouverte</span>
                                        @else
                                            <span class="badge bg-secondary">clôturée</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('publications.montrer', $publication) }}"
                                           class="btn btn-sm btn-outline-sanglien">Suivre</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
