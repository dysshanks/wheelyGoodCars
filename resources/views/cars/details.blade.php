@extends('layouts.app')
@section('title', 'Voertuiggegevens controleren')

@section('content')
    <div class="max-w-lg mx-auto fade-in">
        <ul class="steps steps-3 mb-4xl">
            <li class="step step-primary font-display font-600">
                <span class="text-zinc-400">Kenteken</span>
            </li>
            <li class="step step-primary font-display font-600 text-white">Gegevens</li>
            <li class="step step-primary font-display font-600 text-white">Prijs & opslaan</li>
        </ul>

        <form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data" data-validate>
            @csrf

            <div class="alert alert--success mb-2xl">
                <div class="flex items-center gap-md w-full">
                    <x-icon-check />
                    <div class="flex-1 min-w-0">
                        <p class="text-success-text text-xs font-display font-600">Voertuig gevonden via RDW</p>
                        <p class="text-success-text/70 text-xs">Controleer de gegevens en vul aan waar nodig.</p>
                    </div>
                    <span class="plate-badge">{{ $rdw['license_plate'] }}</span>
                </div>
            </div>

            <input type="hidden" name="license_plate" value="{{ $rdw['license_plate'] }}">

            <div class="card mb-lg">
                <div class="card-body p-2xl">
                    <h2 class="card-title mb-xl">Voertuiggegevens</h2>
                    <div class="grid grid-cols-2 gap-lg">
                        @php
                            $fields = [
                                ['make', 'Merk', 'text', $rdw['make'], false],
                                ['model', 'Model', 'text', $rdw['model'], false],
                                ['production_year', 'Bouwjaar', 'number', $rdw['production_year'], true],
                                ['color', 'Kleur', 'text', $rdw['color'], true],
                                ['seats', 'Zitplaatsen', 'number', $rdw['seats'], true],
                                ['doors', 'Deuren', 'number', $rdw['doors'], true],
                                ['weight', 'Gewicht (kg)', 'number', $rdw['weight'], true],
                            ];
                        @endphp
                        @foreach($fields as [$name, $label, $type, $value, $nullable])
                            <x-input-group :label="$label" :name="$name" :type="$type" :value="$value" :required="!$nullable" :error="$errors->first($name)" />
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-2xl">
                <div class="card-body p-2xl">
                    <h2 class="card-title mb-xl">Prijs & km-stand</h2>
                    <div class="grid grid-cols-2 gap-lg">
                        <div class="field-wrapper col-span-2 mb-xl">
                            <label class="input-label">Vraagprijs (€)</label>
                            <div class="relative">
                                <span class="absolute text-zinc-500 font-display font-600" style="left:var(--space-md);top:50%;transform:translateY(-50%)">€</span>
                                <input type="number" name="price" value="{{ old('price') }}" min="1" max="999999" step="1" placeholder="0" required class="input-field" style="padding-left:var(--space-2xl)" data-validate>
                            </div>
                            @error('price')<p class="field-error">⚠ {{ $message }}</p>@enderror
                        </div>
                        <div class="field-wrapper col-span-2 mb-xl">
                            <label class="input-label">Kilometerstand</label>
                            <div class="relative">
                                <input type="number" name="mileage" value="{{ old('mileage') }}" min="0" max="9999999" placeholder="0" required class="input-field" style="padding-right:var(--space-4xl)" data-validate>
                                <span class="absolute text-zinc-600 text-xs font-display" style="right:var(--space-md);top:50%;transform:translateY(-50%)">km</span>
                            </div>
                            @error('mileage')<p class="field-error">⚠ {{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-2xl">
                <div class="card-body p-2xl">
                    <h2 class="card-title mb-xl">Foto's</h2>
                    <p class="text-zinc-500 text-sm mb-lg">Voeg foto's toe van de auto (max 10, JPEG/PNG/WebP, max 10MB per stuk).</p>
                    <div class="field-wrapper mb-xl">
                        <label class="input-label">Bestanden selecteren</label>
                        <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="input-field file-input" data-validate>
                        @error('images.*')<p class="field-error">⚠ {{ $message }}</p>@enderror
                    </div>
                    <p class="text-zinc-700 text-xs">De foto's worden geüpload via de image service.</p>
                </div>
            </div>

            <div class="flex gap-md">
                <a href="{{ route('cars.create') }}" class="btn btn-outline flex-1">← Terug</a>
                <button type="submit" class="btn btn-primary flex-1">Auto aanbieden ✓</button>
            </div>
        </form>
    </div>
@endsection
