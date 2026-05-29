@props(['listing', 'featured' => false])

<a href="{{ route('listings.show', $listing) }}"
   class="listing-card @if($featured) listing-card--featured @endif">
    @php $img = $listing->primaryImage(); @endphp
    @if($img)
        <div class="listing-card__img-wrap">
            <img src="{{ $img->url() }}" alt="{{ $listing->make }} {{ $listing->model }}"
                 class="listing-card__img" loading="lazy">
        </div>
    @else
        <div class="listing-card__noimg">
            <span class="listing-card__noimg-text">Geen foto</span>
        </div>
    @endif
    <div class="listing-card__body">
        <div class="listing-card__top">
            <span class="listing-card__plate">{{ $listing->license_plate }}</span>
            <span class="listing-card__price">€ {{ number_format($listing->price, 0, ',', '.') }}</span>
        </div>
        <h3 class="listing-card__title">{{ $listing->make }} {{ $listing->model }}</h3>
        <div class="listing-card__specs">
            @if($listing->production_year)
                <span class="listing-card__spec">@include('components.icon-calendar'){{ $listing->production_year }}</span>
            @endif
            <span class="listing-card__spec">@include('components.icon-speed'){{ number_format($listing->mileage, 0, ',', '.') }} km</span>
        </div>
        @if($listing->tags->isNotEmpty())
            <div class="listing-card__tags">
                @foreach($listing->tags as $tag)
                    <x-tag-badge :tag="$tag" small />
                @endforeach
            </div>
        @endif
    </div>
</a>
