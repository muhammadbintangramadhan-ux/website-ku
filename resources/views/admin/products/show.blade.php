@extends('layouts.admin')

@section('title', 'Detail Produk')
@section('page_title', 'Detail Produk')

@section('content')
    <div class="admin-card p-4 p-md-5" style="max-width: 860px;">
        <div class="row g-4 align-items-center">
            <div class="col-md-5">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded-4 border w-100" style="border-color: #F3DFC4 !important; background: #FFF4E2;">
            </div>
            <div class="col-md-7">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="rk-category-tag">{{ $product->category?->name ?? '-' }}</span>
                    @if($product->badge)
                        <span class="badge rounded-pill" style="background-color: #A64218; color: #FFFFFF;">{{ $product->badge }}</span>
                    @endif
                    @if($product->is_active)
                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                    @else
                        <span class="badge rounded-pill text-bg-secondary">Nonaktif</span>
                    @endif
                </div>
                <h2 class="h3 fw-bold mb-1">{{ $product->name }}</h2>
                <div class="small text-muted mb-3">Slug: <code>{{ $product->slug }}</code></div>
                <div class="fs-4 fw-bold mb-3" style="color: #A64218;">{{ $product->formatted_price }}</div>
                <p class="mb-4" style="color: #6B351D;">{{ $product->description }}</p>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-rk-primary btn-sm px-4">
                        <i class="bi bi-pencil me-1"></i> Edit Produk
                    </a>
                    <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="btn btn-rk-secondary btn-sm px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Publik
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
