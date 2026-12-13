<article class="product">
    <div class="product-image">
        <a href="{{ route('listings.show', $listing) }}" aria-label="{{ $listing->title }}">
            @if ($listing->imageUrl())
                <img src="{{ $listing->imageUrl() }}" alt="" loading="lazy" width="360" height="340">
            @else
                <span class="image-placeholder"><x-icon name="camera" /></span>
            @endif
        </a>
        @include('market.save', ['compact' => true])
    </div>
    <div class="product-copy">
        <h3><a href="{{ route('listings.show', $listing) }}">{{ $listing->title }}</a></h3>
        <p class="product-price">{{ $listing->priceLabel() }}</p>
        <div class="product-meta"><span><x-icon name="pin" /> {{ $listing->region }}</span>
            @if ($listing->type !== 'sale')<span class="pill">{{ config('marketplace.types')[$listing->type][0] }}</span>@endif
        </div>
    </div>
</article>
