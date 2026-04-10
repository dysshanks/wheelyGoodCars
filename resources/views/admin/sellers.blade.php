@extends('layouts.app')
@section('title', 'Opvallende aanbieders')

@section('content')
<div class="fade-in">
    <div class="flex gap-1 mb-8 bg-card border border-border rounded-xl p-1 w-fit">
        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2 rounded-lg text-sm font-display font-600 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-brand-500 text-white' : 'text-zinc-400 hover:text-white' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.tags') }}"
           class="px-4 py-2 rounded-lg text-sm font-display font-600 transition-colors {{ request()->routeIs('admin.tags') ? 'bg-brand-500 text-white' : 'text-zinc-400 hover:text-white' }}">
            Tags
        </a>
        <a href="{{ route('admin.sellers') }}"
           class="px-4 py-2 rounded-lg text-sm font-display font-600 transition-colors {{ request()->routeIs('admin.sellers') ? 'bg-brand-500 text-white' : 'text-zinc-400 hover:text-white' }}">
            Aanbieders
        </a>
    </div>
    <div class="flex items-end justify-between mb-8">
        <div>
            <p class="text-brand-500 text-xs font-display font-600 uppercase tracking-widest mb-1">Beheer</p>
            <h1 class="font-display text-3xl font-700 text-white">Opvallende aanbieders</h1>
            <p class="text-zinc-500 text-sm mt-1">Aanbieders met één of meer verdachte signalen.</p>
        </div>
        <a href="{{ route('admin.tags') }}"
           class="border border-border hover:border-zinc-500 text-zinc-400 hover:text-white font-display font-600 text-sm px-4 py-2.5 rounded-lg transition-colors">
            ← Tag statistieken
        </a>
    </div>

    @if($users->isEmpty())
        <div class="border border-border rounded-2xl p-16 text-center">
            <p class="text-zinc-500">Geen opvallende aanbieders gevonden.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($users as $row)
            @php
                $flagCount = $row['flag_count'];
                $riskColor = match(true) {
                    $flagCount >= 4 => ['bg' => 'bg-red-950',    'border' => 'border-red-800',    'badge' => 'bg-red-500',    'text' => 'Hoog risico'],
                    $flagCount >= 2 => ['bg' => 'bg-orange-950', 'border' => 'border-orange-800', 'badge' => 'bg-orange-500', 'text' => 'Gemiddeld risico'],
                    default         => ['bg' => 'bg-yellow-950', 'border' => 'border-yellow-800', 'badge' => 'bg-yellow-500', 'text' => 'Laag risico'],
                };
            @endphp
            <div class="{{ $riskColor['bg'] }} border {{ $riskColor['border'] }} rounded-2xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-zinc-800 flex items-center justify-center font-display font-700 text-white text-sm">
                            {{ strtoupper(substr($row['user']->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-display font-700 text-white">{{ $row['user']->name }}</p>
                            <p class="text-zinc-500 text-xs">{{ $row['user']->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-zinc-500 text-xs">{{ $row['car_count'] }} auto's</span>
                        <span class="{{ $riskColor['badge'] }} text-white font-display font-700 text-xs px-3 py-1 rounded-full">
                            {{ $riskColor['text'] }} — {{ $flagCount }} {{ $flagCount === 1 ? 'signaal' : 'signalen' }}
                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2">
                    @foreach($row['flags'] as $flag)
                    <span class="inline-flex items-center gap-1.5 bg-black/20 border border-white/10 text-white/80 text-xs font-display px-3 py-1.5 rounded-lg">
                        <svg class="w-3 h-3 text-orange-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $flag }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
