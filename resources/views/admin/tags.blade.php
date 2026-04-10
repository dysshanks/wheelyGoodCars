@extends('layouts.app')
@section('title', 'Tag statistieken')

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
            <h1 class="font-display text-3xl font-700 text-white">Tag statistieken</h1>
        </div>
        <a href="{{ route('admin.sellers') }}"
           class="border border-border hover:border-zinc-500 text-zinc-400 hover:text-white font-display font-600 text-sm px-4 py-2.5 rounded-lg transition-colors">
            Opvallende aanbieders →
        </a>
    </div>

    <div class="bg-card border border-border rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border">
                    <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Tag</th>
                    <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Totaal gebruik</th>
                    <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Actief</th>
                    <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5">Verkocht</th>
                    <th class="text-left font-display font-600 text-zinc-400 text-xs uppercase tracking-wider px-5 py-3.5 w-48">Verdeling</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($tags as $tag)
                <tr class="hover:bg-white/[.02] transition-colors">
                    <td class="px-5 py-4">
                        <span class="inline-flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full flex-shrink-0"
                                  style="background-color: {{ $tag->color }}"></span>
                            <span class="font-display font-600 text-white">{{ $tag->name }}</span>
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="font-display font-700 text-white text-base">{{ $tag->cars_count }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-emerald-400 font-600">{{ $tag->active_count }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-zinc-500 font-600">{{ $tag->sold_count }}</span>
                    </td>
                    <td class="px-5 py-4">
                        @if($tag->cars_count > 0)
                            @php
                                $maxCount = $tags->max('cars_count');
                                $activeW  = $maxCount > 0 ? ($tag->active_count / $maxCount) * 100 : 0;
                                $soldW    = $maxCount > 0 ? ($tag->sold_count / $maxCount) * 100 : 0;
                            @endphp
                            <div class="flex gap-0.5 h-2 rounded-full overflow-hidden bg-border w-full">
                                <div class="bg-emerald-500 h-full rounded-l-full transition-all"
                                     style="width: {{ $activeW }}%"></div>
                                <div class="bg-zinc-600 h-full rounded-r-full transition-all"
                                     style="width: {{ $soldW }}%"></div>
                            </div>
                        @else
                            <span class="text-zinc-700 text-xs">Niet gebruikt</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-10 text-center text-zinc-600">Geen tags gevonden.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
