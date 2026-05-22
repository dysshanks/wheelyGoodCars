@extends('layouts.app')
@section('title', 'Auto aanbieden')

@section('content')
    <div class="max-w-lg mx-auto fade-in">
        <ul class="steps steps-3 mb-4xl">
            <li class="step step-primary font-display font-600">Kenteken</li>
            <li class="step font-display font-600 text-zinc-500">Gegevens</li>
            <li class="step font-display font-600 text-zinc-500">Bevestigen</li>
        </ul>

        <div class="card">
            <div class="card-body p-3xl">
                <p class="section-header-badge">Stap 1 van 3</p>
                <h1 class="section-header-title text-2xl mb-xs">Voer het kenteken in</h1>
                <p class="text-zinc-500 text-sm mb-3xl">We zoeken automatisch de voertuiggegevens op via het RDW-register.</p>

                <form method="POST" action="{{ route('cars.lookup') }}" data-validate>
                    @csrf
                    <div class="field-wrapper mb-2xl">
                        <label class="input-label">Kenteken</label>
                        <div class="plate-input-group">
                            <div class="plate-flag">
                                <div class="text-yellow-400 text-xs font-display font-800">NL</div>
                                <div class="w-4 border-t" style="border-color:rgba(250,204,21,0.6)"></div>
                                <div class="text-\[10px\] text-yellow-400">⭐⭐⭐</div>
                            </div>
                            <input type="text" name="license_plate" value="{{ old('license_plate') }}"
                                   placeholder="XX-999-X" maxlength="10" required autocomplete="off" class="plate-input--field" data-validate>
                        </div>
                        @error('license_plate')
                            <p class="field-error">⚠ {{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Zoek voertuiggegevens →</button>
                </form>
            </div>
        </div>

        <p class="text-center text-zinc-600 mt-lg text-xs">Gegevens worden opgehaald via het open RDW-register.</p>
    </div>
@endsection
