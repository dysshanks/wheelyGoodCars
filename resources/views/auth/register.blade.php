@extends('layouts.app')
@section('title', 'Registreren')

@section('content')
    <div class="max-w-md mx-auto fade-in">
        <div class="text-center mb-3xl">
            <p class="section-header-badge">Nieuw account</p>
            <h1 class="section-header-title">Registreren</h1>
        </div>

        <div class="card">
            <div class="card-body p-3xl">
                <form method="POST" action="{{ route('register') }}" data-validate>
                    @csrf
                    <x-input-group label="Naam" name="name" :value="old('name')" required :error="$errors->first('name')" />
                    <x-input-group label="E-mailadres" name="email" type="email" :value="old('email')" required :error="$errors->first('email')" />
                    <x-input-group label="Telefoonnummer" name="phone_number" :value="old('phone_number')" />
                    <div class="field-wrapper mb-xl">
                        <label class="input-label" for="password">Wachtwoord</label>
                        <input type="password" name="password" id="password" required class="input-field @error('password') is-invalid @enderror" data-validate>
                        @error('password')<p class="field-error">⚠ {{ $message }}</p>@enderror
                    </div>
                    <div class="field-wrapper mb-2xl">
                        <label class="input-label" for="password_confirmation">Wachtwoord bevestigen</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required class="input-field" data-validate>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Account aanmaken →</button>
                </form>
            </div>
        </div>

        <p class="text-center text-zinc-500 mt-2xl text-sm">
            Al een account?
            <a href="{{ route('login') }}" class="text-brand-400 hover:text-brand-300 transition-colors">Inloggen</a>
        </p>
    </div>
@endsection
