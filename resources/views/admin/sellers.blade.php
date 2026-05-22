@extends('layouts.app')
@section('title', 'Opvallende aanbieders')

@section('content')
<div class="fade-in">
    <div class="admin-tabs tabs tabs-boxed bg-card border border-border w-fit">
        <a href="{{ route('admin.dashboard') }}" class="tab {{ request()->routeIs('admin.dashboard') ? 'tab-active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.tags') }}" class="tab {{ request()->routeIs('admin.tags') ? 'tab-active' : '' }}">Tags</a>
        <a href="{{ route('admin.sellers') }}" class="tab {{ request()->routeIs('admin.sellers') ? 'tab-active' : '' }}">Aanbieders</a>
    </div>

    <x-section-header title="Opvallende aanbieders" badge="Beheer" description="Aanbieders met één of meer verdachte signalen.">
        <x-slot name="action">
            <a href="{{ route('admin.tags') }}" class="btn btn-outline btn-sm">← Tag statistieken</a>
        </x-slot>
    </x-section-header>

    @if($users->isEmpty())
        <div class="empty-state"><p class="text-zinc-500 text-center">Geen opvallende aanbieders gevonden.</p></div>
    @else
        <div class="flex flex-col gap-lg">
            @foreach($users as $row)
            @php
                $flagCount = $row['flag_count'];
                $riskBadge = match(true) {
                    $flagCount >= 4 => 'badge-error',
                    $flagCount >= 2 => 'badge-warning',
                    default         => 'badge-ghost',
                };
                $riskText = match(true) {
                    $flagCount >= 4 => 'Hoog risico',
                    $flagCount >= 2 => 'Gemiddeld risico',
                    default         => 'Laag risico',
                };
                $riskCardClass = match(true) {
                    $flagCount >= 4 => 'risk-card--high',
                    $flagCount >= 2 => 'risk-card--medium',
                    default         => 'risk-card--low',
                };
            @endphp
            <div class="card risk-card {{ $riskCardClass }} p-2xl">
                <div class="flex items-start justify-between mb-lg">
                    <div class="flex items-center gap-md">
                        <div class="avatar-placeholder">{{ strtoupper(substr($row['user']->name, 0, 1)) }}</div>
                        <div>
                            <p class="font-display font-700 text-white">{{ $row['user']->name }}</p>
                            <p class="text-zinc-500 text-xs">{{ $row['user']->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-md">
                        <span class="text-zinc-500 text-xs">{{ $row['car_count'] }} auto's</span>
                        <span class="badge {{ $riskBadge }} font-700">{{ $riskText }} — {{ $flagCount }} {{ $flagCount === 1 ? 'signaal' : 'signalen' }}</span>
                    </div>
                </div>
                <div class="flex flex-wrap gap-sm">
                    @foreach($row['flags'] as $flag)
                    <span class="badge badge-ghost gap-xs" style="background:rgba(0,0,0,0.2)">
                        <svg class="risk-badge-icon" fill="currentColor" viewBox="0 0 20 20">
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
