@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page_title', 'Kelola Kategori Bakery')

@section('content')
    <div class="row g-4">
        <!-- Add Category Form -->
        <div class="col-lg-4">
            <div class="admin-card p-4">
                <h2 class="h5 fw-bold mb-3">Tambah Kategori</h2>
                <form action="{{ route('admin.categories.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control rk-input @error('name') is-invalid @enderror" placeholder="Contoh: Kue Kering" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-semibold small">Deskripsi (Opsional)</label>
                        <textarea name="description" id="description" rows="3" class="form-control rk-input @error('description') is-invalid @enderror" placeholder="Deskripsi singkat kategori...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-rk-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>

        <!-- Category List -->
        <div class="col-lg-8">
            <div class="admin-card p-4">
                <h2 class="h5 fw-bold mb-3">Daftar Kategori</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="small" style="color: #7C5844;">
                            <tr>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Jumlah Produk</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>
                                        <div class="fw-bold" style="color: #4B2B19;">{{ $category->name }}</div>
                                        @if($category->description)
                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit($category->description, 50) }}</div>
                                        @endif
                                    </td>
                                    <td><code>{{ $category->slug }}</code></td>
                                    <td>
                                        <span class="badge rounded-pill" style="background-color: #F3DFC4; color: #6B351D;">
                                            {{ $category->products_count }} produk
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-primary rounded-3" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Edit Category Modal -->
                                <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content rounded-4 border-0" style="background-color: #FFF9F1;">
                                            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header border-bottom" style="border-color: #F3DFC4 !important;">
                                                    <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold small">Nama Kategori</label>
                                                        <input type="text" name="name" value="{{ $category->name }}" class="form-control rk-input" required>
                                                    </div>
                                                    <div class="mb-0">
                                                        <label class="form-label fw-semibold small">Deskripsi</label>
                                                        <textarea name="description" rows="3" class="form-control rk-input">{{ $category->description }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-top" style="border-color: #F3DFC4 !important;">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-sm btn-rk-primary px-4">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
