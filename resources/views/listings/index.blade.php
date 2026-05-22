@extends('layouts.app')
@section('title', 'Aanbod')

@section('content')
    <div class="fade-in">

        {{-- Header --}}
        <div class="flex items-end justify-between mb-8">
            <div>
                <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-1">Publiek</p>
                <h1 class="font-display text-3xl font-700 text-white">Auto aanbod</h1>
                <p class="text-zinc-500 text-sm mt-1">Bekijk ons complete aanbod van beschikbare auto's.</p>
            </div>
        </div>

        @livewire('listing-search')

    </div>
@endsection
