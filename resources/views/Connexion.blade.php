@extends('template')

@section('title', 'Connexion - Synchro')

@section('content')
<div class="syn-auth-layout">
    <div class="syn-auth-inner">
        <div class="syn-auth-content">
            <div class="syn-auth-card">
                <div class="syn-auth-card__heading">
                    <h1 class="syn-auth-card__title">Connexion</h1>
                    <p class="syn-auth-card__description">Connecte-toi à ton espace Synchro.</p>
                </div>

                @if ($errors->any())
                    <p class="syn-form-error">{{ $errors->first() }}</p>
                @endif

                <form action="/seConnecter" method="POST" class="syn-form syn-form--spacious">
                    @csrf

                    <div class="syn-form-group">
                        <label for="email" class="syn-form-label">Email :</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="syn-form-control @error('email') is-invalid @enderror"
                            required
                        >
                        @error('email')
                            <p class="syn-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="syn-form-group">
                        <label for="mdp" class="syn-form-label">Mot de passe :</label>
                        <input
                            type="password"
                            id="mdp"
                            name="mdp"
                            class="syn-form-control @error('mdp') is-invalid @enderror"
                            required
                        >
                        @error('mdp')
                            <p class="syn-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="syn-button syn-button--primary syn-button--full">
                        Envoyer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection