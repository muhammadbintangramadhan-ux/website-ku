@extends('layouts.admin')

@section('title', 'Kelola Produk')
@section('page_title', 'Kelola Produk')

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1" style="max-width: 620px;">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control rk-input flex-grow-1" placeholder="Cari nama produk..." style="min-width: 180px;">
                <select name="category_id" class="form-select rk-input" style="max-width: 190px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-rk-secondary px-3">
                    <i class="bi bi-search"></i> Filter
                </button>
            </form>

            <a href="{{ route('admin.products.create') }}" class="btn btn-rk-primary px-4 flex-shrink-0">
                <i class="bi bi-plus-lg me-1"></i> Tambah Produk
            </a>
        </div>

        @if($products->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-basket fs-1" style="color: #D99042;"></i>
                <h3 class="h6 fw-bold mt-3 mb-1">Belum ada data produk</h3>
                <p class="small text-muted mb-3">Tambahkan produk roti atau pastry pertama Anda.</p>
                <a href="{{ route('admin.products.create') }}" class="btn btn-rk-primary btn-sm px-4">Tambah Produk</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="small" style="color: #7C5844;">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $index => $product)
                            <tr>
                                <td class="small fw-semibold">{{ $products->firstItem() + $index }}</td>
                                <td>
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 border" style="width: 56px; height: 44px; object-fit: cover; border-color: #F3DFC4 !important; background: #FFF4E2;">
                                </td>
                                <td>
                                    <div class="fw-bold" style="color: #4B2B19;">{{ $product->name }}</div>
                                    @if($product->badge)
                                        <span class="badge rounded-pill" style="background-color: #F3DFC4; color: #6B351D; font-size: 0.7rem;">{{ $product->badge }}</span>
                                    @endif
                                </td>
                                <td><span class="rk-category-tag">{{ $product->category?->name ?? '-' }}</span></td>
                                <td class="fw-bold" style="color: #A64218;">{{ $product->formatted_price }}</td>
                                <td>
                                    @if($product->is_active)
                                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.products.show', $product) }}" class="btn btn-sm btn-outline-secondary rounded-3" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary rounded-3" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($product->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
                <div class="d-flex justify-content-end mt-3">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
