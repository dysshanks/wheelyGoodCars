@extends('layouts.app')
@section('title', 'Tag statistieken')

@section('content')
<div class="fade-in">
    <div class="admin-tabs tabs tabs-boxed bg-card border border-border w-fit">
        <a href="{{ route('admin.dashboard') }}" class="tab {{ request()->routeIs('admin.dashboard') ? 'tab-active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.tags') }}" class="tab {{ request()->routeIs('admin.tags') ? 'tab-active' : '' }}">Tags</a>
        <a href="{{ route('admin.sellers') }}" class="tab {{ request()->routeIs('admin.sellers') ? 'tab-active' : '' }}">Aanbieders</a>
    </div>

    <x-section-header title="Tag statistieken" badge="Beheer">
        <x-slot name="action">
            <a href="{{ route('admin.sellers') }}" class="btn btn-outline btn-sm">Opvallende aanbieders →</a>
        </x-slot>
    </x-section-header>

    <div class="card card-table">
        <table class="data-table">
            <thead>
                <tr><th>Tag</th><th>Totaal gebruik</th><th>Actief</th><th>Verkocht</th><th class="w-48">Verdeling</th></tr>
            </thead>
            <tbody>
                @forelse($tags as $tag)
                <tr class="hover">
                    <td><span class="inline-flex items-center gap-sm"><span class="w-2.5 h-2.5 rounded-full" style="background:{{ $tag->color }}"></span><span class="font-600 text-white">{{ $tag->name }}</span></span></td>
                    <td><span class="stat-value text-base">{{ $tag->cars_count }}</span></td>
                    <td><span class="text-success font-600">{{ $tag->active_count }}</span></td>
                    <td><span class="text-zinc-500 font-600">{{ $tag->sold_count }}</span></td>
                    <td>
                        @if($tag->cars_count > 0)
                            @php
                                $maxCount = $tags->max('cars_count');
                                $activeW  = $maxCount > 0 ? ($tag->active_count / $maxCount) * 100 : 0;
                                $soldW    = $maxCount > 0 ? ($tag->sold_count / $maxCount) * 100 : 0;
                            @endphp
                            <div class="flex gap-0.5 h-sm rounded-full overflow-hidden bg-zinc-800">
                                <div class="bg-emerald-500 h-full rounded-l-full transition-all" style="width:{{ $activeW }}%"></div>
                                <div class="bg-zinc-600 h-full rounded-r-full transition-all" style="width:{{ $soldW }}%"></div>
                            </div>
                        @else
                            <span class="text-zinc-700 text-xs">Niet gebruikt</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-zinc-600 p-4xl">Geen tags gevonden.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
