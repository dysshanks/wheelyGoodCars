@extends('layouts.app')
@section('title', $listing->make . ' ' . $listing->model)

@section('content')
    <div class="max-w-4xl mx-auto fade-in">

        <a href="{{ route('listings.index') }}"
           class="inline-flex items-center gap-2 text-zinc-500 hover:text-white text-sm transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Terug naar overzicht
        </a>

        {{-- Hero --}}
        <div class="bg-card border border-border rounded-2xl p-8 mb-6">
            <div class="flex items-start justify-between flex-wrap gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="bg-yellow-400 text-black font-display font-800 text-sm px-3 py-1 rounded tracking-widest">
                            {{ $listing->license_plate }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-display font-500 text-emerald-400">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> Te koop
                        </span>
                    </div>
                    <h1 class="font-display text-4xl font-700 text-white">{{ $listing->make }} {{ $listing->model }}</h1>
                    <p class="text-brand-400 font-display text-3xl font-700 mt-2">
                        € {{ number_format($listing->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Specs grid --}}
        <div class="bg-card border border-border rounded-2xl overflow-hidden mb-6">
            <div class="px-6 py-4 border-b border-border">
                <h2 class="font-display font-700 text-white">Voertuiggegevens</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 divide-x divide-y divide-border">
                @php
                    $specs = [
                        ['Merk',            $listing->make],
                        ['Model',           $listing->model],
                        ['Bouwjaar',        $listing->production_year ?? '—'],
                        ['Kleur',           $listing->color ?? '—'],
                        ['Kilometerstand',  number_format($listing->mileage, 0, ',', '.') . ' km'],
                        ['Zitplaatsen',     $listing->seats ?? '—'],
                        ['Deuren',          $listing->doors ?? '—'],
                        ['Gewicht',         $listing->weight ? $listing->weight . ' kg' : '—'],
                        ['Vraagprijs',      '€ ' . number_format($listing->price, 0, ',', '.')],
                    ];
                @endphp
                @foreach($specs as [$label, $value])
                    <div class="px-6 py-4">
                        <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">{{ $label }}</p>
                        <p class="text-white font-display font-600">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tags --}}
        @if($listing->tags->isNotEmpty())
            <div class="bg-card border border-border rounded-2xl p-6 mb-6">
                <h2 class="font-display font-700 text-white mb-4">Kenmerken</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($listing->tags as $tag)
                        <span class="px-3 py-1.5 rounded-lg text-xs font-display font-600 text-white"
                              style="background-color: {{ $tag->color }}22; border: 1px solid {{ $tag->color }}44; color: {{ $tag->color }}">
                            {{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Contact / date info --}}
        <div class="bg-card border border-border rounded-2xl p-6">
            <h2 class="font-display font-700 text-white mb-4">Over deze auto</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Aangeboden op</p>
                    <p class="text-white">{{ $listing->created_at->format('d-m-Y') }}</p>
                </div>
                <div>
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Aangeboden door</p>
                    <p class="text-white">{{ $listing->user->name }}</p>
                </div>
            </div>
        </div>

        {{-- F4: Toast popup after 10 seconds --}}
        <div id="view-toast"
             class="fixed bottom-6 right-6 bg-card border border-border rounded-xl px-5 py-4 shadow-2xl flex items-center gap-3 transition-all duration-500 translate-y-4 opacity-0 pointer-events-none z-50 max-w-sm">
            <div class="w-9 h-9 rounded-full bg-brand-500/20 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
            <div>
                <p class="text-white text-sm font-display font-600">
                    👀 <span id="view-count">{{ $listing->views }}</span> {{ $listing->views === 1 ? 'persoon' : 'mensen' }} bekijken deze auto vandaag
                </p>
                <p class="text-zinc-500 text-xs mt-0.5">Wellicht binnenkort verkocht!</p>
            </div>
            <button onclick="document.getElementById('view-toast').classList.add('translate-y-4','opacity-0','pointer-events-none')"
                    class="text-zinc-600 hover:text-white transition-colors flex-shrink-0 ml-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        setTimeout(() => {
            const toast = document.getElementById('view-toast');
            if (toast) {
                toast.classList.remove('translate-y-4', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100');
            }
        }, 10000);
    </script>
@endpush
