<div>
    {{-- Search & filter bar --}}
    <div class="flex flex-col sm:flex-row gap-4 mb-8">
        <div class="relative flex-1">
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-zinc-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Zoeken op merk of model..."
                class="w-full bg-card border border-border rounded-xl pl-10 pr-4 py-3 text-white text-sm placeholder-zinc-600 focus:border-brand-500 transition"
            >
            @if($search)
                <button wire:click="$set('search', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-600 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            @endif
        </div>

        <select wire:model.live="tagFilter" class="bg-card border border-border rounded-xl px-4 py-3 text-white text-sm focus:border-brand-500 transition appearance-none cursor-pointer min-w-[140px]">
            <option value="">Alle kenmerken</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }} ({{ $tag->cars_count }})</option>
            @endforeach
        </select>
    </div>

    {{-- Results count --}}
    <p class="text-zinc-500 text-xs font-display uppercase tracking-wider mb-4">
        {{ $listings->total() }} auto{{ $listings->total() !== 1 ? 's' : '' }} gevonden
    </p>

    {{-- Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 auto-rows-[300px]">
        @forelse($listings as $listing)
            @php
                $isFeatured = $loop->first || $loop->iteration === 4 || $loop->iteration === 8;
            @endphp
            <a href="{{ route('listings.show', $listing) }}"
               class="group relative bg-card border border-border rounded-2xl overflow-hidden hover:border-brand-500/50 transition-all duration-300 flex flex-col
                      {{ $isFeatured ? 'md:col-span-2 md:row-span-2' : '' }}">

                {{-- Colored header --}}
                <div class="h-2 bg-gradient-to-r from-brand-500 to-brand-400"></div>

                <div class="flex-1 p-5 flex flex-col">
                    {{-- Top row: plate + price --}}
                    <div class="flex items-start justify-between mb-3">
                        <span class="bg-yellow-400 text-black font-display font-800 text-xs px-2.5 py-1 rounded tracking-widest">
                            {{ $listing->license_plate }}
                        </span>
                        <span class="font-display font-700 text-brand-400 text-lg">
                            € {{ number_format($listing->price, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Car title --}}
                    <h3 class="font-display font-700 text-white text-xl mb-1 group-hover:text-brand-400 transition-colors">
                        {{ $listing->make }} {{ $listing->model }}
                    </h3>

                    {{-- Specs row --}}
                    <div class="flex items-center gap-4 text-zinc-500 text-xs mt-auto mb-3">
                        @if($listing->production_year)
                            <span class="flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $listing->production_year }}
                            </span>
                        @endif
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            {{ number_format($listing->mileage, 0, ',', '.') }} km
                        </span>
                    </div>

                    {{-- Tags --}}
                    @if($listing->tags->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5 mt-auto">
                            @foreach($listing->tags as $tag)
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-display font-600"
                                      style="background-color: {{ $tag->color }}18; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}30">
                                    {{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </a>
        @empty
            <div class="col-span-full border border-border rounded-2xl p-16 text-center">
                <div class="w-16 h-16 bg-card rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h2 class="font-display text-lg font-600 text-white mb-2">Geen auto's gevonden</h2>
                <p class="text-zinc-500 text-sm">Probeer je zoekopdracht aan te passen.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($listings->hasPages())
        <div class="mt-10">
            {{ $listings->links(data: ['scrollTo' => false]) }}
        </div>
    @endif
</div>
