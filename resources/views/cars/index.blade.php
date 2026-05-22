@extends('layouts.app')
@section('title', "Mijn auto's")

@section('content')
    <div class="fade-in">
        <x-section-header title="Mijn aangeboden auto's" badge="Dashboard">
            <x-slot name="action">
                <a href="{{ route('cars.create') }}" class="btn btn-primary btn-sm">+ Auto aanbieden</a>
            </x-slot>
        </x-section-header>


        @if($cars->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="2rem" height="2rem" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0M3 17V9l2-5h14l2 5v8M3 9h18"/>
                    </svg>
                </div>
                <h2 class="font-display font-600 text-white text-lg mb-sm">Nog geen auto's aangeboden</h2>
                <p class="text-zinc-500 mb-2xl">Voeg je eerste auto toe om te beginnen met verkopen.</p>
                <a href="{{ route('cars.create') }}" class="btn btn-primary">Eerste auto aanbieden</a>
            </div>
        @else
            @php
                $total  = $cars->total();
                $sold   = $cars->getCollection()->where('sold_at', '!=', null)->count();
                $active = $cars->getCollection()->where('sold_at', null)->count();
            @endphp
            <div class="stats-grid">
                <div class="stat-card"><p class="stat-label">Totaal</p><p class="stat-value">{{ $total }}</p></div>
                <div class="stat-card"><p class="stat-label">Actief</p><p class="stat-value stat-value-success">{{ $active }}</p></div>
                <div class="stat-card"><p class="stat-label">Verkocht</p><p class="stat-value stat-value-muted">{{ $sold }}</p></div>
            </div>

            <div class="card card-table">
                <table class="data-table">
                        <thead>
                            <tr>
                                <th>Kenteken</th><th>Auto</th><th>Jaar</th><th>Km-stand</th><th>Prijs</th><th>Status</th><th class="text-right">Acties</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cars as $car)
                            <tr class="data-row" onclick="window.location='{{ route('cars.show', $car) }}'">
                                <td><span class="plate-badge">{{ rtrim(chunk_split(str_replace('-', '', $car->license_plate), 2, '-'), '-') }}</span></td>
                                <td><p class="font-600 text-white">{{ $car->make }}</p><p class="text-zinc-500 text-xs">{{ $car->model }}</p></td>
                                <td class="text-zinc-300">{{ $car->production_year ?? '—' }}</td>
                                <td class="text-zinc-300">{{ number_format($car->mileage, 0, ',', '.') }} km</td>
                                <td><span class="text-brand-400 font-600">€ {{ number_format($car->price, 0, ',', '.') }}</span></td>
                                <td>
                                    @if($car->isSold())
                                        <span class="status-badge status-badge--sold">Verkocht</span>
                                    @else
                                        <span class="status-badge status-badge--active">Actief</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <form method="POST" action="{{ route('cars.destroy', $car) }}"
                                          onsubmit="return confirm('Weet je zeker dat je deze auto wilt verwijderen?')"
                                          onclick="event.stopPropagation()">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="delete-btn" title="Verwijderen"><x-icon-trash /></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @if($cars->hasPages())
                <div class="pagination-wrap">{{ $cars->links() }}</div>
            @endif
        @endif
    </div>
@endsection
