@extends('layouts.app')
@section('title', 'Aanbod')

@section('content')
    <div class="fade-in">
        <x-section-header title="Auto aanbod" badge="Publiek" description="Bekijk ons complete aanbod van beschikbare auto's." />
        @livewire('listing-search')
    </div>
@endsection
