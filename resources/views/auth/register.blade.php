@extends('layouts.app')
@section('title', 'Registreren')

@section('content')
    <div class="max-w-md mx-auto fade-in">
        <div class="text-center mb-8">
            <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-2">Nieuw account</p>
            <h1 class="font-display text-3xl font-700 text-white">Registreren</h1>
        </div>

        <div class="bg-card border border-border rounded-2xl p-8">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        Naam
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition {{ $errors->has('name') ? 'border-red-500' : '' }}">
                    @error('name')
                    <p class="mt-1.5 text-red-400 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        E-mailadres
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition {{ $errors->has('email') ? 'border-red-500' : '' }}">
                    @error('email')
                    <p class="mt-1.5 text-red-400 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        Telefoonnummer <span class="text-zinc-600 normal-case font-400 tracking-normal">(optioneel)</span>
                    </label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition">
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        Wachtwoord
                    </label>
                    <input type="password" name="password" required
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition {{ $errors->has('password') ? 'border-red-500' : '' }}">
                    @error('password')
                    <p class="mt-1.5 text-red-400 text-xs">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        Wachtwoord bevestigen
                    </label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition">
                </div>

                <button type="submit"
                        class="w-full bg-brand-500 hover:bg-brand-600 active:scale-[.98] text-white font-display font-700 py-3.5 rounded-xl transition-all">
                    Account aanmaken →
                </button>
            </form>
        </div>

        <p class="text-center text-zinc-500 text-sm mt-6">
            Al een account?
            <a href="{{ route('login') }}" class="text-brand-400 hover:text-brand-300 transition-colors">Inloggen</a>
        </p>
    </div>
@endsection
