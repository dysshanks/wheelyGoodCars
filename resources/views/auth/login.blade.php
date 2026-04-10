@extends('layouts.app')
@section('title', 'Inloggen')

@section('content')
    <div class="max-w-md mx-auto fade-in">
        <div class="text-center mb-8">
            <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-2">Welkom terug</p>
            <h1 class="font-display text-3xl font-700 text-white">Inloggen</h1>
        </div>

        <div class="bg-card border border-border rounded-2xl p-8">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        E-mailadres
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full bg-surface border border-border rounded-lg px-4 py-3 text-white text-sm
                              focus:border-brand-500 transition {{ $errors->has('email') ? 'border-red-500' : '' }}">
                    @error('email')
                    <p class="mt-1.5 text-red-400 text-xs">{{ $message }}</p>
                    @enderror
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

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-border bg-surface accent-brand-500">
                        <span class="text-sm text-zinc-400">Onthoud mij</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-brand-500 hover:bg-brand-600 active:scale-[.98] text-white font-display font-700 py-3.5 rounded-xl transition-all">
                    Inloggen →
                </button>
            </form>
        </div>

        <p class="text-center text-zinc-500 text-sm mt-6">
            Nog geen account?
            <a href="{{ route('register') }}" class="text-brand-400 hover:text-brand-300 transition-colors">Registreren</a>
        </p>
    </div>
@endsection
