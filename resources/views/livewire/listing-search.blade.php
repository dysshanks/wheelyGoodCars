<div>
    <div class="search-bar">
        <div class="search-input-wrapper">
            <x-icon-search />
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Zoeken op merk of model..." class="search-input" data-validate>
            @if($search)
                <button wire:click="$set('search', '')" class="search-clear">✕</button>
            @endif
        </div>
        <select wire:model.live="tagFilter" class="search-select">
            <option value="">Alle kenmerken</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }} ({{ $tag->cars_count }})</option>
            @endforeach
        </select>
    </div>

    <p class="results-count">{{ $listings->total() }} auto{{ $listings->total() !== 1 ? 's' : '' }} gevonden</p>

    <div class="listings-grid">
        @forelse($listings as $listing)
            @php
                $isFeatured = $loop->first || $loop->iteration === 4 || $loop->iteration === 8;
            @endphp
            <x-car-card :listing="$listing" :featured="$isFeatured" />
        @empty
            <div class="empty-state col-span-full">
                <div class="empty-state-icon"><x-icon-search /></div>
                <h2 class="font-display font-600 text-white text-lg mb-sm">Geen auto's gevonden</h2>
                <p class="text-zinc-500 text-sm">Probeer je zoekopdracht aan te passen.</p>
            </div>
        @endforelse
    </div>

    @if($listings->hasPages())
        <div class="pagination-wrap">{{ $listings->links(data: ['scrollTo' => false]) }}</div>
    @endif
</div>
