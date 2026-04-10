@extends('layouts.app')
@section('title', $car->make . ' ' . $car->model)

@section('content')
    <div class="max-w-3xl mx-auto fade-in">
        <a href="{{ route('cars.index') }}"
           class="inline-flex items-center gap-2 text-zinc-500 hover:text-white text-sm transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Terug naar overzicht
        </a>

        <div class="flex items-start justify-between mb-8">
            <div>
                <div class="flex items-center gap-3 mb-2">
                <span class="bg-yellow-400 text-black font-display font-800 text-sm px-3 py-1 rounded tracking-widest">
                    {{ $car->license_plate }}
                </span>
                    @if($car->isSold())
                        <span class="inline-flex items-center gap-1.5 text-xs font-display font-500 text-zinc-500">
                        <span class="w-1.5 h-1.5 rounded-full bg-zinc-600"></span> Verkocht
                    </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 text-xs font-display font-500 text-emerald-400">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Actief
                    </span>
                    @endif
                </div>
                <h1 class="font-display text-3xl font-700 text-white">{{ $car->make }} {{ $car->model }}</h1>
                <p class="text-brand-400 font-display text-2xl font-700 mt-1">
                    € {{ number_format($car->price, 0, ',', '.') }}
                </p>
            </div>

            <a href="{{ route('cars.pdf', $car) }}"
               class="flex items-center gap-2 bg-card border border-border hover:border-zinc-500 text-white font-display font-600 text-sm px-5 py-2.5 rounded-xl transition-colors">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                PDF downloaden
            </a>
        </div>

        <div class="bg-card border border-border rounded-2xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="font-display font-700 text-white">Voertuiggegevens</h2>
            </div>
            <div class="grid grid-cols-2 divide-x divide-border">
                @php
                    $specs = [
                        ['Merk',            $car->make],
                        ['Model',           $car->model],
                        ['Bouwjaar',        $car->production_year ?? '—'],
                        ['Kleur',           $car->color ?? '—'],
                        ['Kilometerstand',  number_format($car->mileage, 0, ',', '.') . ' km'],
                        ['Zitplaatsen',     $car->seats ?? '—'],
                        ['Deuren',          $car->doors ?? '—'],
                        ['Gewicht',         $car->weight ? $car->weight . ' kg' : '—'],
                    ];
                @endphp
                @foreach($specs as [$label, $value])
                    <div class="px-6 py-4 {{ $loop->index % 2 === 0 ? '' : '' }} border-b border-border">
                        <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">{{ $label }}</p>
                        <p class="text-white font-display font-600">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        @if($car->tags->isNotEmpty())
            <div class="bg-card border border-border rounded-2xl p-6 mb-6">
                <h2 class="font-display font-700 text-white mb-4">Kenmerken</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($car->tags as $tag)
                        <span class="px-3 py-1.5 rounded-lg text-xs font-display font-600 text-white"
                              style="background-color: {{ $tag->color }}22; border: 1px solid {{ $tag->color }}44; color: {{ $tag->color }}">
                {{ $tag->name }}
            </span>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="bg-card border border-border rounded-2xl p-6">
            <h2 class="font-display font-700 text-white mb-4">Overig</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Aangeboden op</p>
                    <p class="text-white">{{ $car->created_at->format('d-m-Y') }}</p>
                </div>
                <div>
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Aantal views</p>
                    <p class="text-white">{{ $car->views }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
