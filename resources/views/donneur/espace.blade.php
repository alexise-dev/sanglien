@extends('layouts.app')

@section('titre', 'Mon espace')

@section('contenu')
@php($donneur = auth()->user()->donneur)
<div class="row justify-content-center">
    <div class="col-lg-8">

        <h1 class="titre-section h3 mb-4">Mon espace donneur</h1>

        <div class="carte p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-muted small text-uppercase">Donneur</div>
                    <div class="h5 mb-0">{{ auth()->user()->name }}</div>
                    <div class="text-muted">
                        {{ $donneur?->ville?->nom }}@if($donneur?->quartier) · {{ $donneur->quartier }}@endif
                    </div>
                </div>
                <div class="text-end">
                    <div class="text-muted small text-uppercase">Groupe</div>
                    <div class="groupe-sanguin">{{ $donneur?->groupe?->libelle }}</div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="carte p-4 h-100">
                    <div class="text-muted small text-uppercase mb-1">Disponibilité</div>
                    @if ($donneur?->estDisponible())
                        <div class="h5 text-success mb-1">Disponible</div>
                        <p class="text-muted mb-0 small">Tu peux être contacté pour un don.</p>
                    @else
                        <div class="h5 text-warning mb-1">Indisponible</div>
                        <p class="text-muted mb-0 small">
                            Prochain don possible le
                            <strong>{{ $donneur?->prochainDon()?->format('d/m/Y') }}</strong>.
                        </p>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <div class="carte p-4 h-100">
                    <div class="text-muted small text-uppercase mb-1">Dernier don</div>
                    <div class="h5 mb-1">
                        {{ $donneur?->dernier_don?->format('d/m/Y') ?? 'Aucun don enregistré' }}
                    </div>
                    <p class="text-muted mb-0 small">90 jours obligatoires entre deux dons.</p>
                </div>
            </div>
        </div>

        <div class="carte p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <h2 class="h6 text-uppercase text-muted mb-0">Demandes pour toi</h2>
                @if ($aRepondre > 0)
                    <span class="badge bg-danger">{{ $aRepondre }} à répondre</span>
                @else
                    <span class="badge bg-light text-dark">à jour</span>
                @endif
            </div>

            @if ($dernieres->isEmpty())
                <p class="text-muted mb-0">
                    Aucune demande en cours à {{ $donneur?->ville?->nom }} pour ton groupe.
                </p>
            @else
                <ul class="list-unstyled mb-0">
                    @foreach ($dernieres as $demande)
                        <li class="d-flex justify-content-between align-items-center gap-2 py-2 border-bottom">
                            <div>
                                <div class="fw-semibold">{{ $demande->auteur() }}</div>
                                <div class="small text-muted">
                                    {{ $demande->groupe?->libelle ?? 'tous groupes' }} ·
                                    {{ $demande->ville?->nom }}
                                    @if ($demande->delai)
                                        · avant le {{ $demande->delai->format('d/m H\hi') }}
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('publications.montrer', $demande) }}" class="btn btn-sm btn-outline-sanglien">
                                Répondre
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif

            <a href="{{ route('donneur.demandes') }}" class="btn btn-sanglien btn-sm mt-3">Voir toutes mes demandes</a>
        </div>

    </div>
</div>
@endsection
