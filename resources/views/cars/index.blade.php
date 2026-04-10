@extends('layouts.app')
@section('title', "Mijn auto's")

@section('content')
    <div class="fade-in">

        {{-- Header --}}
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-1">Dashboard</p>
                <h1 class="font-display text-3xl font-700 text-white">Mijn aangeboden auto's</h1>
            </div>
            <a href="{{ route('cars.create') }}"
               class="bg-brand-500 hover:bg-brand-600 text-white font-display font-600 text-sm px-5 py-2.5 rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Auto aanbieden
            </a>
        </div>

        @if($cars->isEmpty())
            {{-- Empty state --}}
            <div class="border border-border rounded-2xl p-16 text-center">
                <div class="w-16 h-16 bg-card rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M3 17V9l2-5h14l2 5v8M3 9h18"/>
                    </svg>
                </div>
                <h2 class="font-display text-lg font-600 text-white mb-2">Nog geen auto's aangeboden</h2>
                <p class="text-zinc-500 text-sm mb-6">Voeg je eerste auto toe om te beginnen met verkopen.</p>
                <a href="{{ route('cars.create') }}"
                   class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white font-display font-600 text-sm px-5 py-2.5 rounded-lg transition-colors">
                    Eerste auto aanbieden
                </a>
            </div>

        @else
            {{-- Stats bar --}}
            <div class="grid grid-cols-3 gap-4 mb-6">
                @php
                    $total  = $cars->total();
                    $sold   = $cars->getCollection()->where('sold_at', '!=', null)->count();
                    $active = $cars->getCollection()->where('sold_at', null)->count();
                @endphp
                <div class="bg-card border border-border rounded-xl p-4">
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Totaal</p>
                    <p class="font-display text-2xl font-700">{{ $total }}</p>
                </div>
                <div class="bg-card border border-border rounded-xl p-4">
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Actief</p>
                    <p class="font-display text-2xl font-700 text-emerald-400">{{ $active }}</p>
                </div>
                <div class="bg-card border border-border rounded-xl p-4">
                    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-1">Verkocht</p>
                    <p class="font-display text-2xl font-700 text-zinc-500">{{ $sold }}</p>
                </div>
            </div>

            {{-- Table --}}
            <div class="bg-card border border-border rounded-2xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="border-b border-border">
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Kenteken</th>
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Auto</th>
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Jaar</th>
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Km-stand</th>
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Prijs</th>
                        <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Status</th>
                        <th class="text-right font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Acties</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                    @foreach($cars as $car)
                        <tr class="hover:bg-white/[.02] transition-colors group"
                            onclick="window.location='{{ route('cars.show', $car) }}'">
                            {{-- Plate --}}
                            <td class="px-5 py-4">
                            <span class="inline-block bg-yellow-400 text-black font-display font-700 text-xs px-2.5 py-1 rounded tracking-widest">
                                {{ chunk_split(str_replace('-', '', $car->license_plate), 2, '-') }}
                            </span>
                            </td>

                            {{-- Make / model --}}
                            <td class="px-5 py-4">
                                <p class="font-display font-600 text-white">{{ $car->make }}</p>
                                <p class="text-zinc-500 text-xs mt-0.5">{{ $car->model }}</p>
                            </td>

                            {{-- Year --}}
                            <td class="px-5 py-4 text-zinc-300">
                                {{ $car->production_year ?? '—' }}
                            </td>

                            {{-- Mileage --}}
                            <td class="px-5 py-4 text-zinc-300">
                                {{ number_format($car->mileage, 0, ',', '.') }} km
                            </td>

                            {{-- Price --}}
                            <td class="px-5 py-4">
                            <span class="font-display font-600 text-brand-400">
                                € {{ number_format($car->price, 0, ',', '.') }}
                            </span>
                            </td>

                            <td class="px-5 py-4">
                                @if($car->isSold())
                                    <span class="inline-flex items-center gap-1.5 text-xs font-display font-500 text-zinc-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-zinc-600"></span> Verkocht
                                </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-xs font-display font-500 text-emerald-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Actief
                                </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('cars.destroy', $car) }}"
                                      onsubmit="return confirm('Weet je zeker dat je deze auto wilt verwijderen?')"
                                      onclick="event.stopPropagation()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-zinc-600 hover:text-red-400 transition-colors opacity-0 group-hover:opacity-100"
                                            title="Verwijderen">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if($cars->hasPages())
                <div class="mt-6 flex justify-center">
                    {{ $cars->links() }}
                </div>
            @endif
        @endif

    </div>
@endsection
