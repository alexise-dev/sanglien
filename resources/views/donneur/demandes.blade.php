@extends('layouts.app')

@section('titre', 'Mes demandes')

@section('contenu')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
    <div>
        <h1 class="titre-section h3 mb-1">Demandes qui te concernent</h1>
        <p class="text-muted mb-0">
            {{ $donneur->groupe?->libelle }} · {{ $donneur->ville?->nom }} —
            seules les demandes compatibles avec ton groupe et ta ville apparaissent.
        </p>
    </div>
    <a href="{{ route('espace') }}" class="btn btn-outline-sanglien btn-sm">Mon espace</a>
</div>

@if (! $donneur->estDisponible())
    <div class="alert alert-warning">
        Ton dernier don date de moins de 90 jours. Tu peux répondre, mais la structure devra
        attendre le <strong>{{ $donneur->prochainDon()?->format('d/m/Y') }}</strong>.
    </div>
@endif

@if ($demandes->isEmpty())
    <div class="carte p-5 text-center">
        <p class="h5 mb-2">Aucune demande en cours pour ton profil.</p>
        <p class="text-muted mb-0">
            Tu seras prévenu dès qu'une structure de {{ $donneur->ville?->nom }} cherchera
            ton groupe sanguin.
        </p>
    </div>
@else
    <div class="row g-3">
        @foreach ($demandes as $demande)
            @php($maReponse = $mesReponses->get($demande->id))
            <div class="col-md-6">
                <div class="carte p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        @if ($demande->type === 'demande')
                            <span class="badge badge-urgent">{{ $demande->libelleType() }}</span>
                        @elseif ($demande->type === 'collecte')
                            <span class="badge badge-collecte">{{ $demande->libelleType() }}</span>
                        @else
                            <span class="badge badge-type">{{ $demande->libelleType() }}</span>
                        @endif
                        @if ($maReponse)
                            <span class="badge {{ $maReponse->reponse === 'disponible' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $maReponse->reponse }}
                            </span>
                        @else
                            <span class="badge bg-danger">à répondre</span>
                        @endif
                    </div>

                    <div class="h6 mb-1">{{ $demande->auteur() }}</div>
                    <p class="text-muted small mb-2">
                        {{ $demande->ville?->nom }}
                        @if ($demande->groupe)
                            · {{ $demande->groupe->libelle }}
                        @endif
                        @if ($demande->delai)
                            · avant le {{ $demande->delai->format('d/m H\hi') }}
                        @endif
                    </p>

                    @if ($demande->message)
                        <p class="small">{{ \Illuminate\Support\Str::limit($demande->message, 120) }}</p>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        <form method="POST" action="{{ route('publications.repondre', $demande) }}">
                            @csrf
                            <input type="hidden" name="reponse" value="disponible">
                            <button type="submit" class="btn btn-sanglien btn-sm">Je suis disponible</button>
                        </form>
                        <form method="POST" action="{{ route('publications.repondre', $demande) }}">
                            @csrf
                            <input type="hidden" name="reponse" value="indisponible">
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Je ne peux pas</button>
                        </form>
                        <a href="{{ route('publications.montrer', $demande) }}" class="btn btn-link btn-sm">Détail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
