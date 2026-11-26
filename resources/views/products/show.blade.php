@extends('layouts.app')

@section('title', $product->name . ' — ' . config('bakery.name'))

@section('content')
    <section class="py-5 rk-section-light">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color: #6B351D;">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" style="color: #6B351D;">Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page" style="color: #A64218;">{{ $product->name }}</li>
                </ol>
            </nav>

            <div class="bg-white rounded-4 p-3 p-md-5 border shadow-sm" style="border-color: #F3DFC4 !important;">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="position-relative rounded-4 overflow-hidden border" style="background-color: #FFF9F1; border-color: #F3DFC4 !important; aspect-ratio: 4/3;">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-100 h-100 object-fit-cover">
                            @if($product->badge)
                                <span class="rk-product-badge fs-6 px-3 py-2">{{ $product->badge }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="mb-2">
                            <a href="{{ route('products.index', ['kategori' => $product->category?->slug]) }}" class="rk-category-tag text-decoration-none">
                                {{ $product->category?->name ?? 'Bakery' }}
                            </a>
                        </div>

                        <h1 class="display-5 fw-bold mb-2">{{ $product->name }}</h1>
                        <div class="fs-2 fw-bold mb-4" style="color: #A64218;">{{ $product->formatted_price }}</div>

                        <p class="mb-4" style="color: #6B351D; font-size: 1.02rem; line-height: 1.75;">
                            {{ $product->description }}
                        </p>

                        <!-- Quantity & Add to Cart -->
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                            <div class="d-inline-flex align-items-center rounded-pill border px-2 py-1" style="border-color: #D99042 !important; background-color: #FFF9F1;">
                                <button type="button" id="detailQtyMinus" class="btn btn-sm border-0 fw-bold" style="color: #4B2B19;" aria-label="Kurangi jumlah">
                                    <i class="bi bi-dash-lg"></i>
                                </button>
                                <input type="number" id="detailQty" value="1" min="1" max="99" class="form-control border-0 bg-transparent text-center fw-bold p-0" style="width: 48px; color: #4B2B19;" aria-label="Jumlah produk">
                                <button type="button" id="detailQtyPlus" class="btn btn-sm border-0 fw-bold" style="color: #4B2B19;" aria-label="Tambah jumlah">
                                    <i class="bi bi-plus-lg"></i>
                                </button>
                            </div>

                            <button
                                type="button"
                                class="btn btn-rk-primary btn-lg px-4 js-add-to-cart"
                                data-id="{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-price="{{ $product->price }}"
                                data-image="{{ $product->image_url }}"
                                data-qty-target="detailQty"
                            >
                                <i class="bi bi-bag-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </div>

                        <div class="d-flex flex-wrap gap-2 pt-3 border-top" style="border-color: #F3DFC4 !important;">
                            <a href="https://wa.me/{{ config('bakery.whatsapp') }}?text={{ urlencode('Halo RotiKita Bakery, saya ingin memesan ' . $product->name . ' (' . $product->formatted_price . ').') }}" target="_blank" rel="noopener" class="btn btn-rk-secondary btn-sm px-3">
                                <i class="bi bi-whatsapp me-1 text-success"></i> Pesan Langsung via WhatsApp
                            </a>
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="py-5 rk-section-cream border-top" style="border-color: #F3DFC4 !important;">
            <div class="container">
                <h2 class="h3 fw-bold mb-4">Produk Terkait Lainnya</h2>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach($relatedProducts as $related)
                        <div class="col">
                            <x-product-card :product="$related" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
