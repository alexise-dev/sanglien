@extends('layouts.app')

@section('titre', 'Inscription structure')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-lg-7">

        <h1 class="titre-section h3 mb-1">Inscrire une structure de santé</h1>
        <p class="text-muted mb-4">
            Clinique, hôpital, maternité ou association. Le compte est vérifié par un administrateur
            avant la première publication.
        </p>

        <form method="POST" action="{{ route('structure.inscription.store') }}" class="carte p-4">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label obligatoire" for="nom_structure">Nom de la structure</label>
                    <input type="text" class="form-control @error('nom_structure') is-invalid @enderror"
                           id="nom_structure" name="nom_structure" value="{{ old('nom_structure') }}" required>
                    @error('nom_structure') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label obligatoire" for="type">Type</label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="">— Choisir —</option>
                        <option value="hopital" @selected(old('type') === 'hopital')>Hôpital</option>
                        <option value="clinique" @selected(old('type') === 'clinique')>Clinique</option>
                        <option value="maternite" @selected(old('type') === 'maternite')>Maternité</option>
                        <option value="association" @selected(old('type') === 'association')>Association</option>
                    </select>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label obligatoire" for="ville_id">Ville</label>
                    <select class="form-select @error('ville_id') is-invalid @enderror" id="ville_id" name="ville_id" required>
                        <option value="">— Choisir —</option>
                        @foreach ($villes->groupBy('district') as $district => $liste)
                            <optgroup label="{{ $district }}">
                                @foreach ($liste as $ville)
                                    <option value="{{ $ville->id }}" @selected(old('ville_id') == $ville->id)>{{ $ville->nom }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('ville_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="contact">Téléphone de la structure</label>
                    <input type="text" class="form-control" id="contact" name="contact" value="{{ old('contact') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label obligatoire" for="referent">Référent (ton nom)</label>
                    <input type="text" class="form-control @error('referent') is-invalid @enderror"
                           id="referent" name="referent" value="{{ old('referent') }}" required>
                    @error('referent') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label obligatoire" for="telephone">Téléphone du référent</label>
                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                           id="telephone" name="telephone" value="{{ old('telephone') }}"
                           placeholder="+225 07 00 00 00 00" required>
                    @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label obligatoire" for="password">Mot de passe</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                           id="password" name="password" minlength="8" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label obligatoire" for="password_confirmation">Confirmer</label>
                    <input type="password" class="form-control" id="password_confirmation"
                           name="password_confirmation" required>
                </div>
            </div>

            <div class="d-grid d-sm-block mt-4">
                <button type="submit" class="btn btn-sanglien px-4">Créer le compte structure</button>
            </div>
        </form>

        <p class="text-muted small mt-3 mb-0">
            Aucun justificatif n'est demandé en version de démonstration. En production, un agrément
            ou un contact vérifiable serait exigé avant validation.
        </p>
    </div>
</div>
@endsection
