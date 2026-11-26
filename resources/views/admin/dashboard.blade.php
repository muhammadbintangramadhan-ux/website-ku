@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard RotiKita Bakery')

@section('content')
    <!-- Summary Stat Cards -->
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-sm-6 col-xl-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-semibold mb-1" style="color: #7C5844;">Total Produk</div>
                    <div class="display-6 fw-bold" style="color: #4B2B19;">{{ $totalProducts }}</div>
                </div>
                <div class="admin-stat-icon">
                    <i class="bi bi-basket2-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-semibold mb-1" style="color: #7C5844;">Produk Aktif</div>
                    <div class="display-6 fw-bold" style="color: #A64218;">{{ $activeProducts }}</div>
                </div>
                <div class="admin-stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-4">
            <div class="admin-card p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-semibold mb-1" style="color: #7C5844;">Total Kategori</div>
                    <div class="display-6 fw-bold" style="color: #6B351D;">{{ $totalCategories }}</div>
                </div>
                <div class="admin-stat-icon">
                    <i class="bi bi-tags-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Latest Products -->
        <div class="col-lg-8">
            <div class="admin-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h5 fw-bold mb-0">Produk Terbaru</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-rk-primary btn-sm px-3">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-rk-secondary btn-sm px-3">
                            Semua Produk
                        </a>
                    </div>
                </div>

                @if($latestProducts->isEmpty())
                    <p class="small text-muted mb-0">Belum ada produk yang ditambahkan.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="small" style="color: #7C5844;">
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestProducts as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="rounded-3" style="width: 42px; height: 42px; object-fit: cover; background: #FFF4E2;">
                                                <span class="fw-semibold" style="color: #4B2B19;">{{ $item->name }}</span>
                                            </div>
                                        </td>
                                        <td><span class="rk-category-tag">{{ $item->category?->name ?? '-' }}</span></td>
                                        <td class="fw-semibold" style="color: #A64218;">{{ $item->formatted_price }}</td>
                                        <td>
                                            @if($item->is_active)
                                                <span class="badge rounded-pill text-bg-success">Aktif</span>
                                            @else
                                                <span class="badge rounded-pill text-bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Category Summary -->
        <div class="col-lg-4">
            <div class="admin-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Kategori Bakery</h2>
                    <a href="{{ route('admin.categories.index') }}" class="small fw-bold text-decoration-none" style="color: #A64218;">Kelola</a>
                </div>
                <div class="d-flex flex-column gap-2">
                    @forelse($categoriesWithCount as $cat)
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3" style="background-color: #FFF9F1; border: 1px solid #F3DFC4;">
                            <span class="fw-semibold" style="color: #4B2B19;">{{ $cat->name }}</span>
                            <span class="badge rounded-pill" style="background-color: #6B351D; color: #FFF4E2;">{{ $cat->products_count }} produk</span>
                        </div>
                    @empty
                        <p class="small text-muted mb-0">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
