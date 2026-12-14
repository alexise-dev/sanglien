@extends('layouts.app')

@section('titre', 'Annonces')

@section('contenu')
<section class="hero">
    <div class="kicker">Côte d'Ivoire · Grand-Bassam</div>
    <h1>Du sang.<br>Maintenant. Près de chez toi.</h1>
    <p class="lead mb-4">
        Les structures de santé publient leurs besoins. Les donneurs compatibles de la même ville
        sont prévenus immédiatement, et répondent en un geste.
    </p>

    <div class="row g-2 g-md-3 mb-4" style="max-width: 640px;">
        <div class="col-6 col-md-3">
            <div class="stat">
                <div class="valeur">{{ $stats['donneurs'] }}</div>
                <div class="libelle">Donneurs</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat">
                <div class="valeur">{{ $stats['disponibles'] }}</div>
                <div class="libelle">Disponibles</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat">
                <div class="valeur">{{ $stats['demandes'] }}</div>
                <div class="libelle">Demandes</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat">
                <div class="valeur">{{ $stats['villes'] }}</div>
                <div class="libelle">Villes</div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @guest
            <a href="{{ route('inscription') }}" class="btn btn-accent px-4">Devenir donneur</a>
            <a href="#annonces" class="btn btn-ghost px-4">Voir les besoins</a>
        @else
            @if (auth()->user()->donneur)
                <a href="{{ route('donneur.demandes') }}" class="btn btn-accent px-4">Mes demandes</a>
            @endif
            @if (auth()->user()->estStructure() || auth()->user()->estAdmin() || auth()->user()->role === 'operateur')
                <a href="{{ route('publications.creer') }}" class="btn btn-accent px-4">Publier un besoin</a>
            @endif
            <a href="#annonces" class="btn btn-ghost px-4">Voir les besoins</a>
        @endguest
    </div>
</section>

<div id="annonces" class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
    <div>
        <h2 class="titre-section h4 mb-1">Annonces en cours</h2>
        <p class="text-muted mb-0">Besoins urgents, journées de collecte et informations.</p>
    </div>
    @auth
        @if (auth()->user()->estStructure() || auth()->user()->estAdmin() || auth()->user()->role === 'operateur')
            <a href="{{ route('publications.creer') }}" class="btn btn-outline-accent btn-sm">Publier</a>
        @endif
    @endauth
</div>

@if ($demandes->isEmpty())
    <div class="carte p-5 text-center">
        <p class="h5 mb-2">Aucune publication pour le moment.</p>
        <p class="text-muted mb-3">Les annonces apparaissent ici dès qu'une structure publie un besoin.</p>
        @guest
            <a href="{{ route('inscription') }}" class="btn btn-accent">Devenir donneur</a>
        @endguest
    </div>
@else
    <div class="row g-3">
        @foreach ($demandes as $demande)
            <div class="col-md-6 col-lg-4">
                <div class="carte carte-demande p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        @if ($demande->type === 'demande')
                            <span class="badge badge-urgent">{{ $demande->libelleType() }}</span>
                        @elseif ($demande->type === 'collecte')
                            <span class="badge badge-collecte">{{ $demande->libelleType() }}</span>
                        @else
                            <span class="badge badge-type">{{ $demande->libelleType() }}</span>
                        @endif
                        <span class="text-muted small">{{ $demande->ville?->nom }}</span>
                    </div>

                    @if ($demande->groupe)
                        <div class="groupe-sanguin mb-2">{{ $demande->groupe->libelle }}</div>
                    @else
                        <div class="groupe-sanguin mb-2" style="font-size:1.5rem;">Tous groupes</div>
                    @endif

                    <div class="fw-semibold mb-1">{{ $demande->auteur() }}</div>

                    @if ($demande->type === 'demande')
                        <p class="text-muted small mb-2">
                            {{ $demande->nombre }} donneur(s) recherché(s)
                            @if ($demande->delai)
                                · avant le {{ $demande->delai->format('d/m/Y à H\hi') }}
                            @endif
                        </p>
                    @elseif ($demande->type === 'collecte')
                        <p class="text-muted small mb-2">
                            {{ $demande->lieu }}
                            @if ($demande->date_collecte)
                                · {{ $demande->date_collecte->format('d/m/Y à H\hi') }}
                            @endif
                        </p>
                    @endif

                    @if ($demande->message)
                        <p class="small mb-3" style="color:#C2CBD6">
                            {{ \Illuminate\Support\Str::limit($demande->message, 110) }}
                        </p>
                    @endif

                    <a href="{{ route('publications.montrer', $demande) }}"
                       class="btn btn-ghost btn-sm mt-auto">Voir l'annonce</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $demandes->links() }}
    </div>
@endif
@endsection
