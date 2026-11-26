<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — {{ config('bakery.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/rotikita.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #FFF4E2;
        }
        .admin-shell {
            min-height: 100vh;
            display: flex;
        }
        .admin-sidebar {
            width: 260px;
            background-color: #4B2B19;
            color: #FFF4E2;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.72rem 1rem;
            border-radius: 0.85rem;
            color: #F3DFC4;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }
        .admin-nav-link:hover {
            background-color: rgba(255, 244, 226, 0.1);
            color: #FFFFFF;
        }
        .admin-nav-link.active {
            background-color: #D99042;
            color: #4B2B19;
        }
        .admin-topbar {
            background-color: #FFF9F1;
            border-bottom: 1px solid #F3DFC4;
        }
        .admin-card {
            background-color: #FFFFFF;
            border: 1px solid #F3DFC4;
            border-radius: 1.15rem;
            box-shadow: 0 6px 20px rgba(75, 43, 25, 0.05);
        }
        .admin-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background-color: #FFF4E2;
            color: #A64218;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <!-- Desktop Sidebar -->
        <aside class="admin-sidebar d-none d-lg-flex p-3">
            <div class="bg-white rounded-4 px-3 py-2 mb-4 text-center">
                <img src="{{ asset('logo/rotikita-logo.svg') }}" alt="RotiKita Bakery" height="40">
            </div>

            <div class="small text-uppercase fw-bold px-2 mb-2" style="color: #D99042; letter-spacing: 0.08em; font-size: 0.72rem;">
                Menu Admin
            </div>
            <nav class="d-flex flex-column gap-1 flex-grow-1">
                <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="bi bi-basket2"></i> Kelola Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kelola Kategori
                </a>
                <hr class="my-3" style="border-color: rgba(243, 223, 196, 0.2);">
                <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
            </nav>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-auto pt-3 border-top" style="border-color: rgba(243, 223, 196, 0.2) !important;">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 rounded-pill btn-sm fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start" tabindex="-1" id="adminMobileSidebar" style="background-color: #4B2B19; color: #FFF4E2; width: 260px;">
            <div class="offcanvas-header">
                <div class="bg-white rounded-3 px-2 py-1">
                    <img src="{{ asset('logo/rotikita-logo.svg') }}" alt="RotiKita Bakery" height="36">
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <nav class="d-flex flex-column gap-1 flex-grow-1">
                    <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="bi bi-basket2"></i> Kelola Produk
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Kelola Kategori
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="admin-nav-link">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                    </a>
                </nav>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 rounded-pill btn-sm fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="admin-topbar px-3 px-md-4 py-3 d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm d-lg-none border" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" style="border-color: #F3DFC4 !important; color: #4B2B19;">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="small fw-semibold d-none sm-inline d-sm-inline" style="color: #6B351D;">
                        <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-rk-secondary px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
