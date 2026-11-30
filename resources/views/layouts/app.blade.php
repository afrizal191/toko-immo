<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Toko Immo') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
    try {
        if (localStorage.getItem('sidebar-collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    } catch (e) {}
</script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
@auth
    @php $isAdmin = auth()->user()->role === 'admin'; @endphp

    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('home') }}" class="sidebar-brand">
                    <i class="bi bi-shop"></i> <span>{{ config('app.name') }}</span>
                </a>
                <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup menu" title="Tutup menu">
                    <i class="bi bi-chevron-double-left"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('home') }}" class="sidebar-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if ($isAdmin)
                    <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                    <a href="{{ route('produk.index') }}" class="sidebar-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Produk
                    </a>
                @endif

                <a href="{{ route('pelanggan.index') }}" class="sidebar-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Pelanggan
                </a>
                <a href="{{ route('pesanan.index') }}" class="sidebar-link {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt"></i> Pesanan
                </a>

                @if ($isAdmin)
                    <div class="sidebar-label">Administrasi</div>
                    <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart-line"></i> Laporan
                    </a>
                    <a href="{{ route('pengguna.index') }}" class="sidebar-link {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i> Pengguna
                    </a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <div class="lh-sm">
                        <div class="fw-semibold text-white">{{ auth()->user()->name }}</div>
                        <small class="text-uppercase">{{ auth()->user()->role }}</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <div class="main-area">
            <header class="topbar">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="sidebarToggle" aria-label="Buka/tutup menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="topbar-brand">{{ config('app.name') }}</span>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>
        <script>
        const root = document.documentElement;
        const desktop = window.matchMedia('(min-width: 992px)');

        function toggleSidebar() {
            if (desktop.matches) {
                const collapsed = root.classList.toggle('sidebar-collapsed');
                try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
            } else {
                document.body.classList.toggle('sidebar-open');
            }
        }

        document.getElementById('sidebarToggle')?.addEventListener('click', toggleSidebar);
        document.getElementById('sidebarClose')?.addEventListener('click', toggleSidebar);
        document.getElementById('sidebarBackdrop')?.addEventListener('click', () => {
            document.body.classList.remove('sidebar-open');
        });
    </script>
@else
    <div class="guest-wrap">
        <div class="text-center mb-4">
            <div class="guest-logo"><i class="bi bi-shop"></i></div>
            <h2 class="fw-bold mb-0">{{ config('app.name') }}</h2>
            <p class="text-muted">Sistem manajemen toko</p>
        </div>

        @yield('content')

        <div class="text-center mt-3 small">
            <a href="{{ route('login') }}">Masuk</a> &middot; <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>
@endauth
</body>
</html>
