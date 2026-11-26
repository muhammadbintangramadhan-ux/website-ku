@extends('layouts.app')

@section('title', 'Menu Produk — ' . config('bakery.name'))

@section('content')
    <section class="py-5 rk-section-light border-bottom" style="border-color: #F3DFC4 !important;">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <span class="rk-pill-eyebrow mb-2">
                        <i class="bi bi-basket2-fill" style="color: #A64218;"></i> Katalog RotiKita
                    </span>
                    <h1 class="display-5 fw-bold mb-2">Menu Roti &amp; Pastry Fresh</h1>
                    <p class="mb-0" style="color: #7C5844;">
                        Pilih roti lembut, croissant renyah, hingga camilan manis yang dipanggang hangat setiap hari.
                    </p>
                </div>
                <div class="col-lg-5">
                    <form action="{{ route('products.index') }}" method="GET" class="d-flex gap-2">
                        @if(request('kategori'))
                            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                        @endif
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control rk-input" placeholder="Cari roti coklat, croissant, keju...">
                        <button type="submit" class="btn btn-rk-primary px-4 flex-shrink-0">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Category Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('products.index', request()->only('q')) }}" class="rk-filter-pill {{ !request('kategori') ? 'active' : '' }}">
                    Semua Menu
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('products.index', array_filter(['kategori' => $category->slug, 'q' => request('q')])) }}"
                       class="rk-filter-pill {{ request('kategori') === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                        <span class="badge rounded-pill" style="background-color: rgba(217, 144, 66, 0.25); color: inherit;">
                            {{ $category->products_count }}
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5 rk-section-cream">
        <div class="container">
            @if($products->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 border" style="border-color: #F3DFC4 !important;">
                    <i class="bi bi-search fs-1" style="color: #D99042;"></i>
                    <h3 class="h5 fw-bold mt-3 mb-1">Produk tidak ditemukan</h3>
                    <p class="small mb-3" style="color: #7C5844;">Coba kata kunci lain atau lihat semua menu kami.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-rk-primary btn-sm px-4">Reset Filter</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach($products as $product)
                        <div class="col">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>

                @if($products->hasPages())
                    <div class="d-flex justify-content-center mt-5">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
