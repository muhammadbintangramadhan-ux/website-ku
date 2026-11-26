@extends('layouts.app')

@section('title', 'Kontak — ' . config('bakery.name'))

@section('content')
    <section class="py-5 rk-section-light border-bottom" style="border-color: #F3DFC4 !important;">
        <div class="container text-center">
            <span class="rk-pill-eyebrow mb-2">
                <i class="bi bi-chat-heart-fill" style="color: #A64218;"></i> Hubungi Kami
            </span>
            <h1 class="display-5 fw-bold mb-2">Kunjungi &amp; Hubungi RotiKita Bakery</h1>
            <p class="mb-0 mx-auto" style="color: #7C5844; max-width: 580px;">
                Kami siap membantu pemesanan roti harian, hampers keluarga, hingga snack box untuk acara kantor dan arisan.
            </p>
        </div>
    </section>

    <section class="py-5 rk-section-cream">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="rk-feature-card">
                        <div class="rk-feature-icon"><i class="bi bi-geo-alt"></i></div>
                        <h3 class="h6 fw-bold mb-2">Alamat Toko</h3>
                        <p class="small mb-0" style="color: #7C5844;">{{ config('bakery.address') }}</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="rk-feature-card">
                        <div class="rk-feature-icon"><i class="bi bi-whatsapp"></i></div>
                        <h3 class="h6 fw-bold mb-2">WhatsApp</h3>
                        <p class="small mb-2" style="color: #7C5844;">{{ config('bakery.whatsapp_display') }}</p>
                        <a href="https://wa.me/{{ config('bakery.whatsapp') }}?text={{ urlencode('Halo RotiKita Bakery, saya ingin memesan roti.') }}" target="_blank" rel="noopener" class="small fw-bold text-decoration-none" style="color: #A64218;">
                            Chat Sekarang <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="rk-feature-card">
                        <div class="rk-feature-icon"><i class="bi bi-telephone"></i></div>
                        <h3 class="h6 fw-bold mb-2">Telepon &amp; Instagram</h3>
                        <p class="small mb-1" style="color: #7C5844;">Telp: {{ config('bakery.phone') }}</p>
                        <a href="{{ config('bakery.instagram_url') }}" target="_blank" rel="noopener" class="small fw-bold text-decoration-none" style="color: #A64218;">
                            {{ config('bakery.instagram') }}
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="rk-feature-card">
                        <div class="rk-feature-icon"><i class="bi bi-clock"></i></div>
                        <h3 class="h6 fw-bold mb-2">Jam Operasional</h3>
                        <p class="small mb-1" style="color: #7C5844;">{{ config('bakery.hours.weekday') }}</p>
                        <p class="small mb-0" style="color: #7C5844;">{{ config('bakery.hours.weekend') }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 bg-white rounded-4 p-4 p-md-5 border shadow-sm text-center" style="border-color: #F3DFC4 !important;">
                <h2 class="h4 fw-bold mb-2">Pesan Lebih Mudah Melalui WhatsApp</h2>
                <p class="small mb-4 mx-auto" style="color: #7C5844; max-width: 560px;">
                    Tambahkan produk favoritmu ke keranjang belanja, lalu klik tombol <strong>Pesan via WhatsApp</strong> untuk mengirim daftar pesanan otomatis ke admin kami.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('products.index') }}" class="btn btn-rk-secondary px-4">Lihat Daftar Menu</a>
                    <a href="https://wa.me/{{ config('bakery.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-rk-primary px-4">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi WhatsApp Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
