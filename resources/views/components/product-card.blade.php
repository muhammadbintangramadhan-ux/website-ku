@props(['product'])

<article class="rk-product-card">
    <a href="{{ route('products.show', $product->slug) }}" class="rk-product-thumb d-block text-decoration-none">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        @if($product->badge)
            <span class="rk-product-badge">{{ $product->badge }}</span>
        @endif
    </a>
    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
        <div class="mb-2">
            <span class="rk-category-tag">{{ $product->category?->name ?? 'Bakery' }}</span>
        </div>
        <h3 class="h5 fw-bold mb-1">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none" style="color: #4B2B19;">
                {{ $product->name }}
            </a>
        </h3>
        <p class="small mb-3 flex-grow-1" style="color: #7C5844;">
            {{ \Illuminate\Support\Str::limit($product->description, 75) }}
        </p>
        <div class="d-flex align-items-center justify-content-between pt-2 border-top" style="border-color: #F3DFC4 !important;">
            <span class="rk-price">{{ $product->formatted_price }}</span>
            <button
                type="button"
                class="btn btn-rk-primary btn-sm px-3 js-add-to-cart"
                data-id="{{ $product->id }}"
                data-name="{{ $product->name }}"
                data-price="{{ $product->price }}"
                data-image="{{ $product->image_url }}"
            >
                <i class="bi bi-bag-plus me-1"></i> Tambah
            </button>
        </div>
    </div>
</article>
