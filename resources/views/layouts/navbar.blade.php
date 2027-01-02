<nav class="navbar navbar-expand-lg navbar-dark sigap-navbar shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white text-decoration-none" href="/">
            <span>SIGAP</span>
            <span class="badge fw-semibold" style="background-color: rgba(255,255,255,0.16); color: #FFFFFF; font-size: 0.7rem; padding: 0.35em 0.65em;">
                Kelurahan Kemiri
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @auth
                    @if(auth()->user()->role === 'warga')
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('warga/laporan') || (request()->is('warga/laporan/*') && ! request()->is('warga/laporan/create'))])
                               href="/warga/laporan">Laporan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('warga/laporan/create')])
                               href="/warga/laporan/create">Buat Laporan</a>
                        </li>
                    @elseif(auth()->user()->role === 'pegawai')
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('pegawai/dashboard')])
                               href="/pegawai/dashboard">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('pegawai/laporan*')])
                               href="/pegawai/laporan">Semua Laporan</a>
                        </li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('admin/kategori*')])
                               href="/admin/kategori">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('admin/rt*')])
                               href="/admin/rt">RT/RW</a>
                        </li>
                        <li class="nav-item">
                            <a @class(['nav-link', 'active fw-semibold' => request()->is('admin/pegawai*')])
                               href="/admin/pegawai">Pegawai</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.warga.*') ? 'active fw-semibold' : '' }}"
                               href="{{ route('admin.warga.index') }}">Warga</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-2">
                @auth
                    <li class="nav-item">
                        <span class="navbar-text text-white-50 small me-lg-2">
                            Halo, <span class="text-white fw-medium">{{ auth()->user()->name }}</span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="/logout" class="d-inline">
                            @csrf
                            <button class="btn btn-sm px-3" style="border: 1px solid rgba(255,255,255,0.5); color: #FFFFFF; background: transparent;">
                                Keluar
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a href="/login" class="btn btn-sm px-3 text-decoration-none" style="color: #FFFFFF; background: transparent; border: none;">
                            Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/register" class="btn btn-sm fw-semibold px-3 text-decoration-none" style="background-color: #FFFFFF; color: #1B365D; border: 1px solid #FFFFFF;">
                            Daftar
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
