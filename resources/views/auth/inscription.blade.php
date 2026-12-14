@extends('layouts.app')

@section('titre', 'Devenir donneur')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-9">

        <h1 class="titre-section h3 mb-1">Devenir donneur de sang</h1>
        <p class="text-muted mb-4">
            Inscription gratuite. Tu seras contacté uniquement lorsqu'une structure de santé
            de ta ville cherche ton groupe sanguin.
        </p>

        <form method="POST" action="{{ route('inscription.store') }}" class="carte p-4">
            @csrf

            <h2 class="h6 text-uppercase text-muted mb-3">1. Identité</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="nom">Nom et prénoms</label>
                    <input type="text" class="form-control @error('nom') is-invalid @enderror"
                           id="nom" name="nom" value="{{ old('nom') }}" required>
                    @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="telephone">Téléphone (WhatsApp)</label>
                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                           id="telephone" name="telephone" value="{{ old('telephone') }}"
                           placeholder="+225 07 00 00 00 00" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h2 class="h6 text-uppercase text-muted mb-3">2. Localisation</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="ville_id">Ville</label>
                    <select class="form-select @error('ville_id') is-invalid @enderror"
                            id="ville_id" name="ville_id" required>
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
                    @error('ville_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="quartier">Quartier</label>
                    <input type="text" class="form-control @error('quartier') is-invalid @enderror"
                           id="quartier" name="quartier" value="{{ old('quartier') }}"
                           placeholder="Ex. Quartier France">
                    @error('quartier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h2 class="h6 text-uppercase text-muted mb-3">3. Don de sang</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="groupe_id">Groupe sanguin</label>
                    <select class="form-select @error('groupe_id') is-invalid @enderror"
                            id="groupe_id" name="groupe_id" required>
                        <option value="">— Choisir —</option>
                        @foreach ($groupes as $groupe)
                            <option value="{{ $groupe->id }}" @selected(old('groupe_id') == $groupe->id)>
                                {{ $groupe->libelle }}
                            </option>
                        @endforeach
                    </select>
                    @error('groupe_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="dernier_don">Date du dernier don</label>
                    <input type="date" class="form-control @error('dernier_don') is-invalid @enderror"
                           id="dernier_don" name="dernier_don"
                           value="{{ old('dernier_don') }}" max="{{ date('Y-m-d') }}">
                    <div class="form-text">Laisser vide si tu n'as jamais donné.</div>
                    @error('dernier_don') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <h2 class="h6 text-uppercase text-muted mb-3">4. Compte</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="password">Mot de passe</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" required minlength="8">
                    <div class="form-text">8 caractères minimum.</div>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label obligatoire" for="password_confirmation">Confirmer</label>
                    <input type="password" class="form-control" id="password_confirmation"
                           name="password_confirmation" required>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input @error('consentement') is-invalid @enderror"
                       type="checkbox" id="consentement" name="consentement" value="1"
                       @checked(old('consentement')) required>
                <label class="form-check-label" for="consentement">
                    J'accepte que mon nom, mon téléphone, ma ville et mon groupe sanguin soient
                    enregistrés pour être contacté en cas de besoin. Je peux supprimer mon compte
                    à tout moment.
                </label>
                @error('consentement') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid d-sm-block">
                <button type="submit" class="btn btn-sanglien px-4">Créer mon compte donneur</button>
            </div>
        </form>

        <p class="text-muted small mt-3 mb-0">
            Aucune donnée médicale n'est demandée. Le groupe sanguin est déclaratif et sera
            confirmé par la structure lors du don.
        </p>

        <p class="text-center text-muted mt-3 mb-0">
            Déjà inscrit(e) ?
            <a href="{{ route('connexion') }}">Se connecter</a>
        </p>

        <p class="text-center text-muted small mt-2 mb-0">
            Tu représentes une clinique ou un hôpital ?
            <a href="{{ route('structure.inscription') }}">Inscrire la structure</a>
        </p>
    </div>
</div>
@endsection
