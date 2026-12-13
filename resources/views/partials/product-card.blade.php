@php
    $firstShade = $product->shades->firstWhere('stock', '>', 0) ?? $product->shades->first();
    $soldOut = $product->shades->sum('stock') === 0;
@endphp
<article class="product-card">
    <a href="{{ route('product.show', $product) }}" class="card-link" aria-label="Lihat detail {{ $product->name }}">
        <div class="product-thumb" style="--tint: {{ $firstShade->hex ?? '#F8BBD0' }}">
            <span class="thumb-emoji" aria-hidden="true">{{ $product->emoji }}</span>
            @if ($product->badge)<span class="badge badge-{{ \Illuminate\Support\Str::slug($product->badge) }}">{{ $product->badge }}</span>@endif
            @if ($product->hasPromo())<span class="badge badge-off">-{{ $product->discount_percent }}%</span>@endif
        </div>
        <div class="card-body">
            <p class="card-cat">{{ $product->grp }} · {{ $product->category }}</p>
            <h3 class="card-title">{{ $product->name }}</h3>
            <p class="card-rating">
                @include('partials.stars', ['rating' => $product->rating_avg])
                <span>{{ $product->rating_avg ? number_format($product->rating_avg, 1, ',', '') : '–' }} ({{ $product->reviews_count ?? 0 }} ulasan)</span>
            </p>
            <p class="price">
                <strong>{{ rupiah($product->final_price) }}</strong>
                @if ($product->hasPromo())<s>{{ rupiah($product->price) }}</s>@endif
            </p>
            <div class="mini-swatches" aria-label="{{ $product->shades->count() }} pilihan shade">
                @foreach ($product->shades->take(6) as $s)<span style="background: {{ $s->hex }}" title="{{ $s->name }}"></span>@endforeach
                <small>{{ $product->shades->count() }} shade</small>
            </div>
            @if ($soldOut)<p class="stock-out">Stok habis</p>@endif
        </div>
    </a>
</article>
