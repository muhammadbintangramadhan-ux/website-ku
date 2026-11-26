@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk: ' . $product->name)

@section('content')
    <div class="admin-card p-4 p-md-5" style="max-width: 860px;">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label for="name" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="form-control rk-input @error('name') is-invalid @enderror" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="category_id" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                    <select name="category_id" id="category_id" class="form-select rk-input @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id) === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label fw-semibold small">Harga (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" min="1" step="500" class="form-control rk-input @error('price') is-invalid @enderror" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="badge" class="form-label fw-semibold small">Label / Badge (Opsional)</label>
                    <input type="text" name="badge" id="badge" value="{{ old('badge', $product->badge) }}" class="form-control rk-input @error('badge') is-invalid @enderror">
                    @error('badge')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold small">Deskripsi Produk <span class="text-danger">*</span></label>
                    <textarea name="description" id="description" rows="4" class="form-control rk-input @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-8">
                    <label for="image" class="form-label fw-semibold small">Ganti Foto Produk (Opsional, Maks 2 MB)</label>
                    <input type="file" name="image" id="image" accept=".jpeg,.jpg,.png,.webp" class="form-control rk-input @error('image') is-invalid @enderror">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="mt-3 d-flex align-items-center gap-3">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 border" style="width: 84px; height: 64px; object-fit: cover; border-color: #F3DFC4 !important; background: #FFF4E2;">
                        <span class="small text-muted">Foto saat ini. Unggah file baru jika ingin mengganti.</span>
                    </div>
                </div>

                <div class="col-md-4 d-flex align-items-start pt-md-4">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold small" for="is_active">Tampilkan di Website (Aktif)</label>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top" style="border-color: #F3DFC4 !important;">
                <button type="submit" class="btn btn-rk-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Perbarui Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-rk-secondary px-4">Kembali</a>
            </div>
        </form>
    </div>
@endsection
