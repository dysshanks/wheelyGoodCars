@extends('layouts.app')
@section('title', $car->make . ' ' . $car->model)

@section('content')
    <div class="max-w-3xl mx-auto fade-in">
        <a href="{{ route('cars.index') }}" class="back-link mb-3xl"><x-icon-arrow-left /> Terug naar overzicht</a>

        <div class="flex items-start justify-between flex-wrap gap-lg mb-3xl">
            <div>
                <div class="flex items-center gap-md mb-sm">
                    <span class="plate-badge plate-badge--lg">{{ $car->license_plate }}</span>
                    @if($car->isSold())
                        <span class="status-badge status-badge--sold">Verkocht</span>
                    @else
                        <span class="status-badge status-badge--active"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Actief</span>
                    @endif
                </div>
                <h1 class="hero-title">{{ $car->make }} {{ $car->model }}</h1>
                <p class="hero-price mt-xs">€ {{ number_format($car->price, 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('cars.pdf', $car) }}" class="btn btn-outline btn-sm gap-sm">
                <x-icon-pdf /> PDF downloaden
            </a>
        </div>

        @if($car->images->isNotEmpty())
            <div class="card mb-2xl">
                <div class="card-body">
                    <h2 class="card-title mb-lg">Foto's</h2>
                    <div class="car-gallery" id="carGallery">
                        @foreach($car->images as $image)
                            <div class="car-gallery__slide">
                                <img src="{{ $image->url() }}" alt="{{ $car->make }} {{ $car->model }}" class="car-gallery__img" loading="lazy">
                                <form method="POST" action="{{ route('cars.images.destroy', $image) }}" class="car-gallery__delete" onsubmit="return confirm('Verwijder deze foto?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="delete-btn" title="Verwijderen"><x-icon-trash /></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="car-gallery__dots" id="galleryDots"></div>
                </div>
            </div>
        @endif

        <div class="card mb-2xl">
            <div class="card-body">
                <h2 class="card-title mb-lg">Foto's toevoegen</h2>
                <form method="POST" action="{{ route('cars.images.upload', $car) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="field-wrapper mb-lg">
                        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="input-field file-input" data-validate>
                        @error('images.*')<p class="field-error">⚠ {{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Uploaden</button>
                </form>
            </div>
        </div>

        <div class="card mb-2xl">
            <div class="card-body">
                <h2 class="card-title mb-lg">Voertuiggegevens</h2>
                <div class="specs-grid">
                    @php
                        $specs = [
                            ['Merk', $car->make],
                            ['Model', $car->model],
                            ['Bouwjaar', $car->production_year ?? '—'],
                            ['Kleur', $car->color ?? '—'],
                            ['Kilometerstand', number_format($car->mileage, 0, ',', '.') . ' km'],
                            ['Zitplaatsen', $car->seats ?? '—'],
                            ['Deuren', $car->doors ?? '—'],
                            ['Gewicht', $car->weight ? $car->weight . ' kg' : '—'],
                        ];
                    @endphp
                    @foreach($specs as [$label, $value])
                        <x-spec-item :label="$label" :value="$value" />
                    @endforeach
                </div>
            </div>
        </div>

        @if($car->tags->isNotEmpty())
            <div class="card mb-2xl">
                <div class="card-body">
                    <h2 class="card-title mb-lg">Kenmerken</h2>
                    <div class="flex flex-wrap gap-sm">
                        @foreach($car->tags as $tag)
                            <x-tag-badge :tag="$tag" />
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <h2 class="card-title mb-lg">Overig</h2>
                <div class="grid grid-cols-2 gap-lg">
                    <div>
                        <p class="spec-item__label">Aangeboden op</p>
                        <p class="spec-item__value">{{ $car->created_at->format('d-m-Y') }}</p>
                    </div>
                    <div>
                        <p class="spec-item__label">Aantal views</p>
                        <p class="spec-item__value">{{ $car->views }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gallery = document.getElementById('carGallery');
            if (!gallery || gallery.children.length <= 1) return;

            const dots = document.getElementById('galleryDots');
            const slides = gallery.children;
            let current = 0;

            slides[current].classList.add('car-gallery__slide--active');

            for (let i = 0; i < slides.length; i++) {
                const dot = document.createElement('button');
                dot.className = 'car-gallery__dot' + (i === 0 ? ' car-gallery__dot--active' : '');
                dot.addEventListener('click', () => goTo(i));
                dots.appendChild(dot);
            }

            function goTo(index) {
                slides[current].classList.remove('car-gallery__slide--active');
                dots.children[current]?.classList.remove('car-gallery__dot--active');
                current = index;
                slides[current].classList.add('car-gallery__slide--active');
                dots.children[current]?.classList.add('car-gallery__dot--active');
            }

            let interval = setInterval(() => goTo((current + 1) % slides.length), 4000);

            gallery.addEventListener('mouseenter', () => clearInterval(interval));
            gallery.addEventListener('mouseleave', () => {
                interval = setInterval(() => goTo((current + 1) % slides.length), 4000);
            });
        });
    </script>
@endpush
