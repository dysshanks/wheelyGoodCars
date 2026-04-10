@extends('layouts.app')
@section('title', 'Voertuiggegevens controleren')

@section('content')
    <div class="max-w-lg mx-auto fade-in">

        {{-- Stepper --}}
        <div class="flex items-center gap-3 mb-10">
            <div class="flex items-center gap-2">
            <span class="w-7 h-7 rounded-full bg-brand-500/20 border border-brand-500 flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </span>
                <span class="text-sm font-display font-600 text-zinc-400">Kenteken</span>
            </div>
            <div class="flex-1 h-px bg-brand-500/40"></div>
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-brand-500 flex items-center justify-center font-display font-700 text-xs text-white">2</span>
                <span class="text-sm font-display font-600 text-white">Gegevens</span>
            </div>
            <div class="flex-1 h-px bg-border"></div>
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-brand-500 flex items-center justify-center font-display font-700 text-xs text-white">3</span>
                <span class="text-sm font-display font-600 text-white">Prijs & opslaan</span>
            </div>
        </div>

        <form method="POST" action="{{ route('cars.store') }}">
            @csrf

            {{-- RDW result banner --}}
            <div class="bg-emerald-950 border border-emerald-800/50 rounded-xl px-4 py-3 flex items-center gap-3 mb-6">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1 min-w-0">
                    <p class="text-emerald-300 text-xs font-display font-600">Voertuig gevonden via RDW</p>
                    <p class="text-emerald-400/70 text-xs mt-0.5 truncate">
                        Controleer de gegevens en vul aan waar nodig.
                    </p>
                </div>
                {{-- Plate badge --}}
                <span class="bg-yellow-400 text-black font-display font-800 text-xs px-2 py-0.5 rounded tracking-widest flex-shrink-0">
                {{ $rdw['license_plate'] }}
            </span>
            </div>

            {{-- Hidden fields --}}
            <input type="hidden" name="license_plate" value="{{ $rdw['license_plate'] }}">

            {{-- Card: Vehicle info --}}
            <div class="bg-card border border-border rounded-2xl p-6 mb-4">
                <h2 class="font-display font-700 text-white text-base mb-5">Voertuiggegevens</h2>

                <div class="grid grid-cols-2 gap-4">
                    @php
                        $fields = [
                            ['make',            'Merk',          'text',   $rdw['make'],            false],
                            ['model',           'Model',         'text',   $rdw['model'],            false],
                            ['production_year', 'Bouwjaar',      'number', $rdw['production_year'],  true],
                            ['color',           'Kleur',         'text',   $rdw['color'],            true],
                            ['seats',           'Zitplaatsen',   'number', $rdw['seats'],            true],
                            ['doors',           'Deuren',        'number', $rdw['doors'],            true],
                            ['weight',          'Gewicht (kg)',  'number', $rdw['weight'],           true],
                        ];
                    @endphp

                    @foreach($fields as [$name, $label, $type, $value, $nullable])
                        <div class="{{ $loop->index < 2 ? 'col-span-2' : '' }}">
                            <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-500 mb-1.5">
                                {{ $label }}
                                @if($nullable)
                                    <span class="text-zinc-700 normal-case font-400 tracking-normal font-body">(optioneel)</span>
                                @endif
                            </label>
                            <input
                                type="{{ $type }}"
                                name="{{ $name }}"
                                value="{{ old($name, $value) }}"
                                {{ !$nullable ? 'required' : '' }}
                                class="w-full bg-surface border border-border rounded-lg px-3.5 py-2.5 text-white text-sm
                               focus:border-brand-500 transition
                               {{ $errors->has($name) ? 'border-red-500' : '' }}"
                            >
                            @error($name)
                            <p class="mt-1 text-red-400 text-xs">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Card: Price & mileage --}}
            <div class="bg-card border border-border rounded-2xl p-6 mb-6">
                <h2 class="font-display font-700 text-white text-base mb-5">Prijs & km-stand</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-500 mb-1.5">
                            Vraagprijs (€)
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500 font-display font-600">€</span>
                            <input
                                type="number"
                                name="price"
                                value="{{ old('price') }}"
                                min="1"
                                step="1"
                                placeholder="0"
                                required
                                class="w-full bg-surface border border-border rounded-lg pl-8 pr-3.5 py-2.5 text-white text-sm
                                   focus:border-brand-500 transition
                                   {{ $errors->has('price') ? 'border-red-500' : '' }}"
                            >
                        </div>
                        @error('price')
                        <p class="mt-1 text-red-400 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="block text-xs font-display font-600 uppercase tracking-wider text-zinc-500 mb-1.5">
                            Kilometerstand
                        </label>
                        <div class="relative">
                            <input
                                type="number"
                                name="mileage"
                                value="{{ old('mileage') }}"
                                min="0"
                                placeholder="0"
                                required
                                class="w-full bg-surface border border-border rounded-lg px-3.5 py-2.5 text-white text-sm
                                   focus:border-brand-500 transition pr-12
                                   {{ $errors->has('mileage') ? 'border-red-500' : '' }}"
                            >
                            <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-600 text-xs font-display">km</span>
                        </div>
                        @error('mileage')
                        <p class="mt-1 text-red-400 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3">
                <a href="{{ route('cars.create') }}"
                   class="flex-1 text-center border border-border hover:border-zinc-600 text-zinc-400 hover:text-white font-display font-600 text-sm py-3 rounded-xl transition-colors">
                    ← Terug
                </a>
                <button type="submit"
                        class="flex-1 bg-brand-500 hover:bg-brand-600 active:scale-[.98] text-white font-display font-700 text-sm py-3 rounded-xl transition-all">
                    Auto aanbieden ✓
                </button>
            </div>

        </form>
    </div>
@endsection
