<!DOCTYPE html>
<html lang='id'>
<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <title>@yield('title', 'SIGAP') - Kelurahan Kemiri </title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class='bg-light'>
    @include('layouts.navbar')
    <main class='container py-4'>
        @include('layouts.alerts')
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
