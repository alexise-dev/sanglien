@extends('layouts.app')

@section('titre', $demande->libelleType())

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <a href="{{ route('publications') }}" class="text-decoration-none small text-muted">&larr; Toutes les annonces</a>

        <div class="carte p-4 mt-2 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                @if ($demande->type === 'demande')
                    <span class="badge badge-urgent">{{ $demande->libelleType() }}</span>
                @elseif ($demande->type === 'collecte')
                    <span class="badge badge-collecte">{{ $demande->libelleType() }}</span>
                @else
                    <span class="badge badge-type">{{ $demande->libelleType() }}</span>
                @endif

                @unless ($demande->estOuverte())
                    <span class="badge bg-secondary">Clôturée</span>
                @endunless
            </div>

            @if ($demande->groupe)
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="groupe-sanguin">{{ $demande->groupe->libelle }}</span>
                    <span class="text-muted">
                        {{ $demande->type === 'demande' ? 'recherché' : 'concerné' }}
                    </span>
                </div>
            @endif

            <h1 class="h4 mb-1">{{ $demande->auteur() }}</h1>
            <p class="text-muted mb-3">
                {{ $demande->ville?->nom }}
                @if ($demande->source === 'operateur')
                    · publié par un opérateur SangLien
                @endif
            </p>

            <ul class="list-unstyled mb-3">
                @if ($demande->type === 'demande')
                    <li><strong>Donneurs recherchés :</strong> {{ $demande->nombre }}</li>
                    @if ($demande->delai)
                        <li><strong>Date limite :</strong> {{ $demande->delai->format('d/m/Y à H\hi') }}</li>
                    @endif
                @endif

                @if ($demande->type === 'collecte')
                    <li><strong>Lieu :</strong> {{ $demande->lieu }}</li>
                    @if ($demande->date_collecte)
                        <li><strong>Date :</strong> {{ $demande->date_collecte->format('d/m/Y à H\hi') }}</li>
                    @endif
                @endif

                <li><strong>Publiée le :</strong> {{ $demande->created_at->format('d/m/Y à H\hi') }}</li>
            </ul>

            @if ($demande->message)
                <p class="mb-0">{{ $demande->message }}</p>
            @endif
        </div>

        {{-- Le donneur répond --}}
        @if ($donneur && $demande->estOuverte())
            @if ($demande->estPourDonneur($donneur))
                <div class="carte p-4 mb-3">
                    <h2 class="h6 text-uppercase text-muted mb-3">Ta réponse</h2>

                    @if ($maReponse)
                        <p class="mb-3">
                            Tu as répondu :
                            <strong>{{ $maReponse->reponse === 'disponible' ? 'disponible' : 'indisponible' }}</strong>
                            <span class="text-muted small">({{ $maReponse->repondu_le->format('d/m/Y à H\hi') }})</span>
                        </p>
                    @endif

                    <div class="d-flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('publications.repondre', $demande) }}">
                            @csrf
                            <input type="hidden" name="reponse" value="disponible">
                            <button type="submit" class="btn btn-sanglien">Je suis disponible</button>
                        </form>
                        <form method="POST" action="{{ route('publications.repondre', $demande) }}">
                            @csrf
                            <input type="hidden" name="reponse" value="indisponible">
                            <button type="submit" class="btn btn-outline-secondary">Je ne peux pas</button>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-light border small">
                    Ton groupe (<strong>{{ $donneur->groupe?->libelle }}</strong>) n'est pas compatible
                    avec cette demande, ou la ville ne correspond pas à la tienne.
                </div>
            @endif
        @endif

        @guest
            <div class="carte p-4 mb-3 text-center">
                <p class="mb-2">Tu es donneur de ce groupe dans cette ville ?</p>
                <a href="{{ route('connexion') }}" class="btn btn-sanglien btn-sm">Se connecter pour répondre</a>
                <a href="{{ route('inscription') }}" class="btn btn-outline-sanglien btn-sm">Devenir donneur</a>
            </div>
        @endguest

        {{-- La structure suit les réponses --}}
        @if ($peutGerer)
            @php
                $disponibles = $demande->reponses->where('reponse', 'disponible');
                $indisponibles = $demande->reponses->where('reponse', 'indisponible');
            @endphp

            <div class="carte p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h2 class="h6 text-uppercase text-muted mb-0">Réponses reçues</h2>
                    <div>
                        <span class="badge bg-success">{{ $disponibles->count() }} disponible(s)</span>
                        <span class="badge bg-secondary">{{ $indisponibles->count() }} indisponible(s)</span>
                        <span class="badge bg-light text-dark">{{ $demande->notifications->count() }} prévenu(s)</span>
                    </div>
                </div>

                @if ($demande->reponses->isEmpty())
                    <p class="text-muted mb-0">Aucune réponse pour le moment.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Donneur</th>
                                    <th>Groupe</th>
                                    <th>Téléphone</th>
                                    <th>Réponse</th>
                                    <th>Le</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($demande->reponses as $reponse)
                                    <tr>
                                        <td>{{ $reponse->donneur->nom }}</td>
                                        <td>{{ $reponse->donneur->groupe?->libelle }}</td>
                                        <td>
                                            @if ($reponse->reponse === 'disponible')
                                                <a href="tel:{{ $reponse->donneur->telephone }}">
                                                    {{ $reponse->donneur->telephone }}
                                                </a>
                                            @else
                                                <span class="text-muted">masqué</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($reponse->reponse === 'disponible')
                                                <span class="badge bg-success">disponible</span>
                                            @else
                                                <span class="badge bg-secondary">indisponible</span>
                                            @endif
                                        </td>
                                        <td class="small text-muted">{{ $reponse->repondu_le?->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mt-2 mb-0">
                        Le numéro n'apparaît qu'après une réponse positive : c'est la règle de confidentialité.
                    </p>
                @endif
            </div>

            @if ($demande->estOuverte())
                <form method="POST" action="{{ route('publications.cloturer', $demande) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm">Clôturer cette publication</button>
                </form>
            @endif
        @endif

    </div>
</div>
@endsection
