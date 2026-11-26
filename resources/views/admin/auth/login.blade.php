<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ config('bakery.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/rotikita.css') }}" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center py-4 px-3" style="background-color: #FFF4E2;">
    <div class="w-100" style="max-width: 440px;">
        <div class="bg-white rounded-4 p-4 p-md-5 border shadow-sm" style="border-color: #F3DFC4 !important;">
            <div class="text-center mb-4">
                <a href="{{ route('home') }}" class="d-inline-block mb-3">
                    <img src="{{ asset('logo/rotikita-logo.svg') }}" alt="RotiKita Bakery" height="52">
                </a>
                <h1 class="h4 fw-bold mb-1">Portal Admin Bakery</h1>
                <p class="small mb-0" style="color: #7C5844;">Masuk untuk mengelola katalog roti, kategori, dan produk.</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success rounded-3 small">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email Admin</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control rk-input @error('email') is-invalid @enderror" placeholder="admin@rotikitabakery.id" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input type="password" name="password" id="password" class="form-control rk-input @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember" style="color: #7C5844;">
                        Ingat saya di perangkat ini
                    </label>
                </div>

                <button type="submit" class="btn btn-rk-primary w-100 py-2 mb-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                </button>

                <div class="text-center">
                    <a href="{{ route('home') }}" class="small text-decoration-none fw-semibold" style="color: #6B351D;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Website Utama
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
