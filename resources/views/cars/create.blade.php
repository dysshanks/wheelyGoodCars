@extends('layouts.app')
@section('title', 'Auto aanbieden')

@section('content')
    <div class="max-w-lg mx-auto fade-in">

        {{-- Stepper --}}
        <div class="flex items-center gap-3 mb-10">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-brand-500 flex items-center justify-center font-display font-700 text-xs text-white">1</span>
                <span class="text-sm font-display font-600 text-white">Kenteken</span>
            </div>
            <div class="flex-1 h-px bg-border"></div>
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-border flex items-center justify-center font-display font-700 text-xs text-zinc-500">2</span>
                <span class="text-sm font-display font-600 text-zinc-500">Gegevens</span>
            </div>
            <div class="flex-1 h-px bg-border"></div>
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-border flex items-center justify-center font-display font-700 text-xs text-zinc-500">3</span>
                <span class="text-sm font-display font-600 text-zinc-500">Bevestigen</span>
            </div>
        </div>

        {{-- Card --}}
        <div class="bg-card border border-border rounded-2xl p-8">
            <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-2">Stap 1 van 3</p>
            <h1 class="font-display text-2xl font-700 text-white mb-1">Voer het kenteken in</h1>
            <p class="text-zinc-500 text-sm mb-8">We zoeken automatisch de voertuiggegevens op via het RDW-register.</p>

            <form method="POST" action="{{ route('cars.lookup') }}">
                @csrf

                {{-- Dutch license plate input --}}
                <div class="mb-6">
                    <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-400 mb-2">
                        Kenteken
                    </label>
                    <div class="relative">
                        {{-- NL flag indicator --}}
                        <div class="absolute left-0 top-0 bottom-0 w-12 bg-blue-700 rounded-l-xl flex flex-col items-center justify-center border border-border gap-0.5">
                            <div class="text-yellow-400 text-xs font-display font-800">NL</div>
                            <div class="w-4 border-t border-yellow-400/60"></div>
                            <div class="text-yellow-400" style="font-size:8px">⭐⭐⭐</div>
                        </div>
                        <input
                            type="text"
                            name="license_plate"
                            value="{{ old('license_plate') }}"
                            placeholder="XX-999-X"
                            maxlength="10"
                            required
                            autocomplete="off"
                            class="plate-input w-full bg-yellow-400 text-black font-display font-800 text-2xl pl-16 pr-4 py-4 rounded-xl border-2
                               {{ $errors->has('license_plate') ? 'border-red-500' : 'border-yellow-400' }}
                               placeholder-black/30 focus:border-yellow-500 transition"
                        >
                    </div>
                    @error('license_plate')
                    <p class="mt-2 text-red-400 text-xs flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $message }}
                    </p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full bg-brand-500 hover:bg-brand-600 active:scale-[.98] text-white font-display font-700 text-base py-3.5 rounded-xl transition-all">
                    Zoek voertuiggegevens →
                </button>
            </form>
        </div>

        <p class="text-center text-zinc-600 text-xs mt-4">
            Gegevens worden opgehaald via het open RDW-register.
        </p>

    </div>
@endsection
