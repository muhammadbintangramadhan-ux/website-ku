@extends('layouts.app')

@section('title', config('bakery.name') . ' — ' . config('bakery.tagline'))

@section('content')
    <!-- Hero Section -->
    <section class="rk-hero py-5 py-lg-6">
        <div class="container py-lg-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6 order-2 order-lg-1">
                    <span class="rk-pill-eyebrow mb-3">
                        <i class="bi bi-brightness-high-fill" style="color: #D99042;"></i>
                        Dipanggang Fresh Setiap Pagi
                    </span>
                    <h1 class="display-4 fw-bold mb-3" style="line-height: 1.15;">
                        Roti Hangat, <span style="color: #A64218;">Bahagia Setiap Hari</span>
                    </h1>
                    <p class="lead mb-4" style="color: #6B351D; max-width: 520px;">
                        Dipanggang fresh setiap pagi dengan bahan pilihan dan penuh cinta. Temukan roti favoritmu dan nikmati setiap gigitan.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#produk-kami" class="btn btn-rk-primary btn-lg px-4">
                            <i class="bi bi-grid-fill me-2"></i>Lihat Menu
                        </a>
                        <a href="https://wa.me/{{ config('bakery.whatsapp') }}?text={{ urlencode('Halo RotiKita Bakery, saya ingin memesan roti.') }}" target="_blank" rel="noopener" class="btn btn-rk-secondary btn-lg px-4">
                            <i class="bi bi-whatsapp me-2"></i>Pesan Roti
                        </a>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-4 pt-2 small fw-semibold" style="color: #7C5844;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #A64218;"></i>
                            <span>100% Tanpa Pengawet</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #A64218;"></i>
                            <span>Halal & Higienis</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: #A64218;"></i>
                            <span>Harga Terjangkau</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2">
                    <div class="rk-hero-visual position-relative">
                        <img src="{{ asset('images/hero-bakery.svg') }}" alt="Aneka roti artisan dan croissant hangat RotiKita Bakery" class="img-fluid rounded-4 w-100">
                        <div class="position-absolute bottom-0 start-0 m-3 m-md-4 px-3 py-2 rounded-4 shadow-sm d-none d-sm-flex align-items-center gap-2" style="background-color: rgba(255, 249, 241, 0.95); border: 1px solid #F3DFC4;">
                            <i class="bi bi-award-fill fs-4" style="color: #D99042;"></i>
                            <div>
                                <div class="fw-bold small" style="color: #4B2B19;">Resep Artisan Keluarga</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Fresh keluar oven pukul 06.30 WIB</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Toko -->
    <section class="py-5 rk-section-cream">
        <div class="container py-2">
            <div class="row g-3 g-md-4">
                <div class="col-6 col-lg-3">
                    <div class="rk-feature-card text-center text-md-start">
                        <div class="rk-feature-icon mx-auto mx-md-0">
                            <i class="bi bi-award"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Bahan Premium &amp; Berkualitas</h3>
                        <p class="small mb-0" style="color: #7C5844;">Tepung pilihan, mentega murni, dan cokelat asli tanpa bahan pengawet.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rk-feature-card text-center text-md-start">
                        <div class="rk-feature-icon mx-auto mx-md-0">
                            <i class="bi bi-fire"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Rasa Lezat &amp; Fresh</h3>
                        <p class="small mb-0" style="color: #7C5844;">Dipanggang setiap pagi agar roti selalu empuk, harum, dan hangat.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rk-feature-card text-center text-md-start">
                        <div class="rk-feature-icon mx-auto mx-md-0">
                            <i class="bi bi-truck"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Pengiriman Cepat</h3>
                        <p class="small mb-0" style="color: #7C5844;">Dikemas rapi dan dikirim cepat agar kelezatan tetap terjaga sampai rumah.</p>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="rk-feature-card text-center text-md-start">
                        <div class="rk-feature-icon mx-auto mx-md-0">
                            <i class="bi bi-heart"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Pelayanan Ramah</h3>
                        <p class="small mb-0" style="color: #7C5844;">Siap melayani pesanan harian, sarapan keluarga, hingga acara spesial.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Favorit Pelanggan / Produk Kami -->
    <section id="produk-kami" class="py-5 rk-section-light border-top border-bottom" style="border-color: #F3DFC4 !important;">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <span class="rk-pill-eyebrow mb-2">
                        <i class="bi bi-star-fill" style="color: #D99042;"></i> Menu Pilihan
                    </span>
                    <h2 class="display-6 fw-bold mb-1">Favorit Pelanggan</h2>
                    <p class="mb-0" style="color: #7C5844;">Roti pilihan yang selalu jadi favorit!</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-rk-secondary">
                    Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-5 rounded-4 bg-white border" style="border-color: #F3DFC4 !important;">
                    <i class="bi bi-basket fs-1" style="color: #D99042;"></i>
                    <p class="mt-2 mb-0 fw-semibold">Belum ada produk yang tersedia saat ini.</p>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    @foreach($products as $product)
                        <div class="col">
                            <x-product-card :product="$product" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- Tentang Kami Section -->
    <section class="py-5 rk-section-cream">
        <div class="container py-3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="p-3 rounded-4 bg-white shadow-sm border" style="border-color: #F3DFC4 !important;">
                        <img src="{{ asset('images/about-bakery.svg') }}" alt="Suasana dapur hangat RotiKita Bakery" class="img-fluid rounded-4 w-100">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="rk-pill-eyebrow mb-3">
                        <i class="bi bi-shop-window" style="color: #A64218;"></i> Tentang Kami
                    </span>
                    <h2 class="display-6 fw-bold mb-3">Dibuat dengan Cinta, Disajikan Hangat</h2>
                    <p class="mb-4" style="color: #6B351D;">
                        RotiKita Bakery adalah UMKM yang menghadirkan roti dan kue berkualitas dengan resep terbaik, bahan pilihan, dan proses pembuatan yang penuh cinta. Kami percaya roti yang baik bisa membuat hari Anda lebih bahagia.
                    </p>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: #F3DFC4; color: #6B351D;">
                                <i class="bi bi-check2-circle fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Bahan Pilihan</h6>
                                <p class="small mb-0" style="color: #7C5844;">Hanya menggunakan tepung, mentega, dan cokelat berkualitas tinggi.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: #F3DFC4; color: #6B351D;">
                                <i class="bi bi-shield-check fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Higienis dan Berkualitas</h6>
                                <p class="small mb-0" style="color: #7C5844;">Proses produksi bersih, terjaga, dan aman untuk seluruh keluarga.</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background-color: #F3DFC4; color: #6B351D;">
                                <i class="bi bi-sunrise fs-5"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0">Selalu Fresh</h6>
                                <p class="small mb-0" style="color: #7C5844;">Dipanggang setiap hari sehingga tekstur dan aromanya selalu optimal.</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="btn btn-rk-secondary">
                        Kenali RotiKita Lebih Dekat <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak CTA Banner -->
    <section class="py-5 rk-section-light border-top" style="border-color: #F3DFC4 !important;">
        <div class="container">
            <div class="rounded-4 p-4 p-md-5 text-center text-md-start d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 shadow-sm" style="background-color: #6B351D; color: #FFF4E2;">
                <div>
                    <h2 class="h3 fw-bold text-white mb-2">Ingin Pesan Roti Hangat atau Snack Box Acara?</h2>
                    <p class="mb-0" style="color: #F3DFC4;">
                        Kunjungi toko kami di {{ config('bakery.address') }} atau hubungi tim kami via WhatsApp.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="https://wa.me/{{ config('bakery.whatsapp') }}?text={{ urlencode('Halo RotiKita Bakery, saya ingin bertanya tentang pemesanan roti.') }}" target="_blank" rel="noopener" class="btn btn-light rounded-pill fw-bold px-4 py-2" style="color: #4B2B19;">
                        <i class="bi bi-whatsapp me-1 text-success"></i> Chat WhatsApp
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-light rounded-pill fw-semibold px-4 py-2">
                        Info Kontak
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
