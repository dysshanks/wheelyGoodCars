@extends('layouts.app')
@section('title', $listing->make . ' ' . $listing->model)

@section('content')
    <div class="max-w-4xl mx-auto fade-in">
        <a href="{{ route('listings.index') }}" class="back-link mb-3xl">
            <x-icon-arrow-left /> Terug naar overzicht
        </a>

        <div class="card card--hero mb-2xl">
            <div class="card-body">
                <div class="flex flex-wrap items-start justify-between gap-lg">
                    <div>
                        <div class="flex items-center gap-md mb-md">
                            <span class="plate-badge plate-badge--lg">{{ $listing->license_plate }}</span>
                            <span class="status-badge status-badge--active">Te koop</span>
                        </div>
                        <h1 class="hero-title">{{ $listing->make }} {{ $listing->model }}</h1>
                        <p class="hero-price">€ {{ number_format($listing->price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-2xl">
            <div class="card-body">
                <h2 class="card-title mb-lg">Voertuiggegevens</h2>
                <div class="specs-grid">
                    @php
                        $specs = [
                            ['Merk', $listing->make],
                            ['Model', $listing->model],
                            ['Bouwjaar', $listing->production_year ?? '—'],
                            ['Kleur', $listing->color ?? '—'],
                            ['Kilometerstand', number_format($listing->mileage, 0, ',', '.') . ' km'],
                            ['Zitplaatsen', $listing->seats ?? '—'],
                            ['Deuren', $listing->doors ?? '—'],
                            ['Gewicht', $listing->weight ? $listing->weight . ' kg' : '—'],
                            ['Vraagprijs', '€ ' . number_format($listing->price, 0, ',', '.')],
                        ];
                    @endphp
                    @foreach($specs as [$label, $value])
                        <x-spec-item :label="$label" :value="$value" />
                    @endforeach
                </div>
            </div>
        </div>

        @if($listing->tags->isNotEmpty())
            <div class="card mb-2xl">
                <div class="card-body">
                    <h2 class="card-title mb-lg">Kenmerken</h2>
                    <div class="flex flex-wrap gap-sm">
                        @foreach($listing->tags as $tag)
                            <x-tag-badge :tag="$tag" />
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <h2 class="card-title mb-lg">Over deze auto</h2>
                <div class="grid grid-cols-2 gap-lg">
                    <div>
                        <p class="spec-item__label">Aangeboden op</p>
                        <p class="spec-item__value">{{ $listing->created_at->format('d-m-Y') }}</p>
                    </div>
                    <div>
                        <p class="spec-item__label">Aangeboden door</p>
                        <p class="spec-item__value">{{ $listing->user->name }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div id="view-toast" class="toast-popup">
            <div class="toast-icon"><x-icon-eye /></div>
            <div class="toast-body">
                <p class="toast-title">👀 <span id="view-count">{{ $listing->views }}</span> {{ $listing->views === 1 ? 'persoon' : 'mensen' }} bekijken deze auto vandaag</p>
                <p class="toast-subtitle">Wellicht binnenkort verkocht!</p>
            </div>
            <button onclick="dismissToast()" class="toast-close"><x-icon-close /></button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        setTimeout(() => {
            const toast = document.getElementById('view-toast');
            if (toast) {
                anime({ targets: toast, translateY: [16, 0], opacity: [0, 1], pointerEvents: ['none', 'auto'], duration: 400, easing: 'easeOutElastic(1, .5)' });
            }
        }, 10000);

        function dismissToast() {
            const toast = document.getElementById('view-toast');
            anime({ targets: toast, translateY: 16, opacity: 0, pointerEvents: 'none', duration: 250, easing: 'easeInQuad' });
        }
    </script>
@endpush
