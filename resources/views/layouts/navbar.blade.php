<nav class='navbar navbar-expand-lg bg-white border-bottom'>
    <div class='container'>
        <a class='navbar-brand' href='/'>SIGAP</a>
        <button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#menu'>
            <span class='navbar-toggler-icon'></span>
        </button>
        <div class='collapse navbar-collapse' id='menu'>
            <ul class='navbar-nav me-auto'>
                @auth
                    @if(auth()->user()->role === 'warga')
                        <li class='nav-item'><a @class(['nav-link', 'active' => request()->is('warga/laporan')
                            || request()->is('warga/laporan/*') && ! request()->is('warga/laporan/create')])
                            href='/warga/laporan'>Laporan Saya</a></li>
                        <li class='nav-item'><a @class(['nav-link', 'active' => request()->is('warga/laporan/create')])
                            href='/warga/laporan/create'>Buat Laporan</a></li>
                    @elseif(auth()->user()->role === 'pegawai')
                        <li class='nav-item'><a class='nav-link' href='/pegawai/dashboard'>Dashboard</a></li>
                        <li class='nav-item'><a class='nav-link' href='/pegawai/laporan'>Semua Laporan</a></li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class='nav-item'><a class='nav-link' href='/admin/kategori'>Kategori</a></li>
                        <li class='nav-item'><a class='nav-link' href='/admin/rt'>RT/RW</a></li>
                        <li class='nav-item'><a class='nav-link' href='/admin/pegawai'>Pegawai</a></li>
                    @endif
                @endauth
            </ul>
            <ul class='navbar-nav'>
                @auth
                    <li class='nav-item'><span class='navbar-text me-3'>{{ auth()->user()->name }}</span></li>
                    <li class='nav-item'>
                        <form method='POST' action='/logout'>
                            @csrf
                            <button class='btn btn-outline-secondary btn-sm'>Keluar</button>
                        </form>
                    </li>
                @else
                    <li class='nav-item'><a class='nav-link' href='/login'>Masuk</a></li>
                    <li class='nav-item'><a class='nav-link' href='/register'>Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
