@extends('layouts.app')

@section('title', 'Tentang Kami — ' . config('bakery.name'))

@section('content')
    <section class="py-5 rk-section-light border-bottom" style="border-color: #F3DFC4 !important;">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <span class="rk-pill-eyebrow mb-3">
                        <i class="bi bi-shop" style="color: #A64218;"></i> Cerita RotiKita Bakery
                    </span>
                    <h1 class="display-5 fw-bold mb-3">Dibuat dengan Cinta, Disajikan Hangat</h1>
                    <p class="lead mb-3" style="color: #6B351D;">
                        RotiKita Bakery adalah UMKM yang menghadirkan roti dan kue berkualitas dengan resep terbaik, bahan pilihan, dan proses pembuatan yang penuh cinta. Kami percaya roti yang baik bisa membuat hari Anda lebih bahagia.
                    </p>
                    <p class="mb-4" style="color: #7C5844;">
                        Berawal dari dapur rumahan yang penuh kehangatan, kami terus menjaga kualitas adonan, proses fermentasi alami, serta kebersihan dapur agar setiap roti yang keluar dari oven selalu lembut, harum, dan aman dinikmati semua usia.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-rk-primary px-4">
                        Jelajahi Menu Kami <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="p-3 rounded-4 bg-white border shadow-sm" style="border-color: #F3DFC4 !important;">
                        <img src="{{ asset('images/about-bakery.svg') }}" alt="Toko RotiKita Bakery" class="img-fluid rounded-4 w-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 rk-section-cream">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 fw-bold mb-2">Nilai Kami di Setiap Adonan</h2>
                <p class="mb-0" style="color: #7C5844;">Komitmen RotiKita Bakery untuk kepuasan setiap pelanggan.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="rk-feature-card text-center">
                        <div class="rk-feature-icon mx-auto">
                            <i class="bi bi-award"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Bahan Pilihan</h3>
                        <p class="small mb-0" style="color: #7C5844;">Kami memilih tepung terigu berkualitas, mentega asli, dan cokelat premium tanpa pemanis buatan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rk-feature-card text-center">
                        <div class="rk-feature-icon mx-auto">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Higienis &amp; Berkualitas</h3>
                        <p class="small mb-0" style="color: #7C5844;">Standar kebersihan dapur yang ketat serta kemasan tertutup rapi untuk menjaga keamanan pangan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="rk-feature-card text-center">
                        <div class="rk-feature-icon mx-auto">
                            <i class="bi bi-sunrise"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2">Selalu Fresh</h3>
                        <p class="small mb-0" style="color: #7C5844;">Setiap roti dipanggang fresh setiap pagi sehingga lembutnya terasa hingga sore hari.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
