<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('bakery.name') . ' — ' . config('bakery.tagline'))</title>
    <meta name="description" content="@yield('meta_description', 'RotiKita Bakery — UMKM toko roti artisan yang menghadirkan roti hangat, pastry, kue, dan camilan manis setiap hari.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon.svg') }}">

    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- RotiKita Custom Theme -->
    <link href="{{ asset('css/rotikita.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Sticky Navbar -->
    <nav id="mainNavbar" class="navbar navbar-expand-lg sticky-top rk-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center py-0" href="{{ route('home') }}">
                <img src="{{ asset('logo/rotikita-logo.svg') }}" alt="RotiKita Bakery" height="46">
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button class="btn-rk-cart-icon" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-label="Buka Keranjang">
                    <i class="bi bi-bag-heart fs-5"></i>
                    <span class="rk-cart-badge" id="cartBadgeCountMobile" style="display:none;">0</span>
                </button>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigasi" style="color: #4B2B19;">
                    <i class="bi bi-list fs-2"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link rk-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rk-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rk-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rk-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rk-nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ auth()->check() ? route('admin.dashboard') : route('admin.login') }}">
                            <i class="bi bi-shield-lock me-1"></i>Admin
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    <button class="btn-rk-cart-icon d-none d-lg-inline-flex" type="button" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-label="Keranjang Belanja">
                        <i class="bi bi-bag-heart fs-5"></i>
                        <span class="rk-cart-badge" id="cartBadgeCount" style="display:none;">0</span>
                    </button>
                    <a href="https://wa.me/{{ config('bakery.whatsapp') }}?text={{ urlencode('Halo RotiKita Bakery, saya ingin memesan roti hangat.') }}" target="_blank" rel="noopener" class="btn btn-rk-primary btn-sm px-4 py-2 w-100 w-lg-auto">
                        <i class="bi bi-whatsapp me-1"></i> Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="rk-footer pt-5 pb-4 mt-auto">
        <div class="container">
            <div class="row g-4 pb-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-inline-block bg-white rounded-4 px-3 py-2 mb-3">
                        <img src="{{ asset('logo/rotikita-logo.svg') }}" alt="RotiKita Bakery" height="42">
                    </div>
                    <p class="small mb-3" style="color: #F3DFC4; max-width: 320px;">
                        {{ config('bakery.tagline') }}. UMKM bakery lokal yang menyajikan roti, pastry, dan camilan manis yang dipanggang fresh setiap pagi.
                    </p>
                    <div class="d-flex align-items-center gap-2 small" style="color: #D99042;">
                        <i class="bi bi-stars"></i>
                        <span>Bahan Pilihan • Higienis • Fresh Setiap Hari</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}">Produk Kami</a></li>
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}">Kontak</a></li>
                        <li><a href="{{ route('admin.login') }}">Login Admin</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Kontak & Lokasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small mb-0" style="color: #F3DFC4;">
                        <li class="d-flex gap-2">
                            <i class="bi bi-geo-alt text-warning"></i>
                            <span>{{ config('bakery.address') }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-telephone text-warning"></i>
                            <span>{{ config('bakery.phone') }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-whatsapp text-warning"></i>
                            <a href="https://wa.me/{{ config('bakery.whatsapp') }}" target="_blank" rel="noopener">{{ config('bakery.whatsapp_display') }}</a>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-instagram text-warning"></i>
                            <a href="{{ config('bakery.instagram_url') }}" target="_blank" rel="noopener">{{ config('bakery.instagram') }}</a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold text-white mb-3">Jam Operasional</h6>
                    <div class="p-3 rounded-4" style="background-color: rgba(255, 244, 226, 0.08); border: 1px solid rgba(217, 144, 66, 0.25);">
                        <p class="small mb-2" style="color: #FFF4E2;">
                            <i class="bi bi-clock me-1 text-warning"></i> {{ config('bakery.hours.weekday') }}
                        </p>
                        <p class="small mb-0" style="color: #FFF4E2;">
                            <i class="bi bi-clock me-1 text-warning"></i> {{ config('bakery.hours.weekend') }}
                        </p>
                    </div>
                </div>
            </div>

            <hr class="rk-footer-divider my-3">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small" style="color: #F3DFC4;">
                <div>&copy; {{ date('Y') }} <strong>{{ config('bakery.name') }}</strong>. Seluruh hak cipta dilindungi.</div>
                <div class="d-flex align-items-center gap-2">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 21V7M12 14C9.5 14 7.5 12 7.5 9.5C10 9.5 12 11.5 12 14ZM12 11C14.5 11 16.5 9 16.5 6.5C14 6.5 12 8.5 12 11Z" stroke="#D99042" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Dipanggang dengan cinta untuk keluarga Indonesia</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Cart Offcanvas Drawer -->
    <div class="offcanvas offcanvas-end rk-offcanvas" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom" style="border-color: #F3DFC4 !important;">
            <h5 class="offcanvas-title fw-bold d-flex align-items-center gap-2" id="cartOffcanvasLabel">
                <i class="bi bi-bag-heart" style="color: #A64218;"></i> Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div id="cartItemsContainer" class="flex-grow-1 overflow-auto pe-1"></div>

            <div class="border-top pt-3 mt-3" style="border-color: #F3DFC4 !important;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-semibold">Estimasi Total</span>
                    <span class="fs-5 fw-bold" id="cartTotalAmount" style="color: #A64218;">Rp0</span>
                </div>
                <div class="d-grid gap-2">
                    <a href="#" id="cartWhatsappCheckout" data-whatsapp="{{ config('bakery.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-rk-primary disabled">
                        <i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp
                    </a>
                    <button type="button" id="cartClearBtn" class="btn btn-sm btn-outline-secondary rounded-pill">
                        Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090;">
        <div id="cartToast" class="toast align-items-center border-0 rounded-4 shadow" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #4B2B19; color: #FFF4E2;">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill text-warning"></i>
                    <span id="cartToastBody">Produk ditambahkan ke keranjang.</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/rotikita.js') }}"></script>
    <script>
        // Sync mobile cart badge with desktop badge
        document.addEventListener('DOMContentLoaded', () => {
            const desktopBadge = document.getElementById('cartBadgeCount');
            const mobileBadge = document.getElementById('cartBadgeCountMobile');
            if (desktopBadge && mobileBadge) {
                const sync = () => {
                    mobileBadge.textContent = desktopBadge.textContent;
                    mobileBadge.style.display = desktopBadge.style.display;
                };
                const observer = new MutationObserver(sync);
                observer.observe(desktopBadge, { childList: true, attributes: true, attributeFilter: ['style'] });
                sync();
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
