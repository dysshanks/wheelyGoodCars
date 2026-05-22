@extends('layouts.app')
@section('title', 'Inloggen')

@section('content')
    <div class="max-w-md mx-auto fade-in">
        <div class="text-center mb-3xl">
            <p class="section-header-badge">Welkom terug</p>
            <h1 class="section-header-title">Inloggen</h1>
        </div>

        <div class="card">
            <div class="card-body p-3xl">
                <form method="POST" action="{{ route('login') }}" data-validate>
                    @csrf
                    <x-input-group label="E-mailadres" name="email" type="email" :value="old('email')" required :error="$errors->first('email')" />
                    <div class="field-wrapper mb-xl">
                        <label class="input-label" for="password">Wachtwoord</label>
                        <input type="password" name="password" id="password" required class="input-field @error('password') is-invalid @enderror" data-validate>
                        @error('password')<p class="field-error">⚠ {{ $message }}</p>@enderror
                    </div>
                    <div class="flex items-center justify-between mb-2xl">
                        <label class="flex items-center gap-sm cursor-pointer">
                            <input type="checkbox" name="remember" class="checkbox checkbox-primary checkbox-sm">
                            <span class="text-sm text-zinc-400">Onthoud mij</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Inloggen →</button>
                </form>
            </div>
        </div>

        <p class="text-center text-zinc-500 mt-2xl text-sm">
            Nog geen account?
            <a href="{{ route('register') }}" class="text-brand-400 hover:text-brand-300 transition-colors">Registreren</a>
        </p>
    </div>
@endsection
