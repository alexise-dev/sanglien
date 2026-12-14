@extends('layouts.app')

@section('titre', 'Publier')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-8">

        <h1 class="titre-section h3 mb-1">Publier une annonce</h1>
        <p class="text-muted mb-4">
            Les donneurs compatibles et disponibles de la ville sont prévenus immédiatement.
            @if ($structure)
                Publication au nom de <strong>{{ $structure->nom }}</strong>.
            @else
                Publication au nom de <strong>{{ auth()->user()->name }}</strong> (saisie pour une structure).
            @endif
        </p>

        <form method="POST" action="{{ route('publications.store') }}" class="carte p-4">
            @csrf

            <div class="mb-4">
                <label class="form-label obligatoire">Type d'annonce</label>
                <div class="d-flex flex-wrap gap-2">
                    <input type="radio" class="btn-check" name="type" id="type-demande" value="demande"
                           @checked(old('type', 'demande') === 'demande')>
                    <label class="btn btn-outline-sanglien" for="type-demande">Demande urgente</label>

                    <input type="radio" class="btn-check" name="type" id="type-collecte" value="collecte"
                           @checked(old('type') === 'collecte')>
                    <label class="btn btn-outline-sanglien" for="type-collecte">Journée de collecte</label>

                    <input type="radio" class="btn-check" name="type" id="type-info" value="info"
                           @checked(old('type') === 'info')>
                    <label class="btn btn-outline-sanglien" for="type-info">Information</label>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="ville_id">Ville</label>
                    <select class="form-select" id="ville_id" name="ville_id" required>
                        <option value="">— Choisir —</option>
                        @foreach ($villes->groupBy('district') as $district => $liste)
                            <optgroup label="{{ $district }}">
                                @foreach ($liste as $ville)
                                    <option value="{{ $ville->id }}" @selected(old('ville_id') == $ville->id)>
                                        {{ $ville->nom }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="groupe_id">Groupe sanguin recherché</label>
                    <select class="form-select" id="groupe_id" name="groupe_id">
                        <option value="">— Tous les groupes —</option>
                        @foreach ($groupes as $groupe)
                            <option value="{{ $groupe->id }}" @selected(old('groupe_id') == $groupe->id)>
                                {{ $groupe->libelle }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Obligatoire pour une demande urgente.</div>
                </div>
            </div>

            <div class="row g-3 mb-3" data-pour="demande">
                <div class="col-md-4">
                    <label class="form-label" for="nombre">Donneurs recherchés</label>
                    <input type="number" class="form-control" id="nombre" name="nombre"
                           min="1" max="20" value="{{ old('nombre', 1) }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label" for="delai">Date limite</label>
                    <input type="datetime-local" class="form-control" id="delai" name="delai"
                           value="{{ old('delai') }}">
                </div>
            </div>

            <div class="row g-3 mb-3" data-pour="collecte">
                <div class="col-md-6">
                    <label class="form-label" for="lieu">Lieu de la collecte</label>
                    <input type="text" class="form-control" id="lieu" name="lieu"
                           value="{{ old('lieu') }}" placeholder="Ex. Hôpital Général de Grand-Bassam">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="date_collecte">Date et heure</label>
                    <input type="datetime-local" class="form-control" id="date_collecte" name="date_collecte"
                           value="{{ old('date_collecte') }}">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label" for="message">Message</label>
                <textarea class="form-control" id="message" name="message" rows="3"
                          maxlength="600">{{ old('message') }}</textarea>
                <div class="form-text">Obligatoire pour une information.</div>
            </div>

            <div class="alert alert-light border small mb-3">
                Tu ne peux pas dépasser <strong>50 personnes prévenues</strong> par annonce
                (limite anti-spam). Les donneurs ayant donné il y a moins de 90 jours sont exclus.
            </div>

            <div class="d-grid d-sm-block">
                <button type="submit" class="btn btn-sanglien px-4">Publier et prévenir les donneurs</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const lireType = () => document.querySelector('input[name="type"]:checked')?.value;
    const blocs = {
        demande: document.querySelector('[data-pour="demande"]'),
        collecte: document.querySelector('[data-pour="collecte"]'),
    };

    function rafraichir() {
        const type = lireType();
        blocs.demande.style.display = type === 'demande' ? '' : 'none';
        blocs.collecte.style.display = type === 'collecte' ? '' : 'none';
        document.getElementById('groupe_id').closest('.col-md-6').style.display = type === 'info' ? 'none' : '';
    }

    document.querySelectorAll('input[name="type"]').forEach((r) => r.addEventListener('change', rafraichir));
    rafraichir();
</script>
@endpush
