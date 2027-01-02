<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIGAP') - Kelurahan Kemiri</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            background-color: #F4F6F9;
            color: #1F2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sigap-navbar {
            background-color: #1B365D;
        }
        .sigap-navbar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            transition: color 0.15s ease;
        }
        .sigap-navbar .nav-link:hover,
        .sigap-navbar .nav-link.active {
            color: #FFFFFF;
        }
        .btn-primary {
            background-color: #1B365D;
            border-color: #1B365D;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #142847;
            border-color: #142847;
        }
        main {
            flex: 1;
        }
        .sigap-footer {
            background-color: #FFFFFF;
            border-top: 1px solid #E5E7EB;
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('layouts.navbar')

    <main class="container py-4 py-md-5">
        @include('layouts.alerts')
        @yield('content')
    </main>

    <footer class="sigap-footer py-3 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small text-muted">
            <div>
                <strong class="text-dark">SIGAP — Kelurahan Kemiri</strong> &copy; {{ date('Y') }}
                <span class="d-none d-sm-inline">• Sistem Informasi Pengaduan Warga</span>
            </div>
            <div>
                Data pribadi Anda dilindungi dan hanya digunakan untuk keperluan verifikasi laporan.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
