@extends('layouts.app')

@section('titre', 'Se connecter')

@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">

        <h1 class="titre-section h3 mb-1">Se connecter</h1>
        <p class="text-muted mb-4">Accède à ton espace donneur.</p>

        <form method="POST" action="{{ route('connexion.store') }}" class="carte p-4">
            @csrf

            <div class="mb-3">
                <label class="form-label" for="telephone">Téléphone</label>
                <input type="tel" class="form-control @error('telephone') is-invalid @enderror"
                       id="telephone" name="telephone" value="{{ old('telephone') }}"
                       placeholder="+225 07 00 00 00 00" required autofocus>
                @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="password">Mot de passe</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror"
                       id="password" name="password" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir" value="1">
                <label class="form-check-label" for="souvenir">Rester connecté sur cet appareil</label>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-sanglien">Se connecter</button>
            </div>
        </form>

        <p class="text-center text-muted mt-3 mb-0">
            Pas encore de compte ?
            <a href="{{ route('inscription') }}">Devenir donneur</a>
        </p>
    </div>
</div>
@endsection
