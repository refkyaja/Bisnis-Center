<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
    <title>Panel Kasir — Bisnis Center</title>
</head>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="tata-letak-aplikasi">

        <aside class="sidebar" id="sidebarApp">
            <div class="sidebar-kepala">
                <a class="sidebar-merek" href="{{ route('kasir.dashboard') }}">
                    <img src="{{ asset('assets/images/logo/Logo_sekolah.png') }}" alt="Logo" class="brand-logo-icon">
                    <span class="brand-logo-text">BisnisCenter<span class="text-warning">.</span></span>
                </a>
                <button class="btn-toggle-sidebar" id="btnToggleSidebar" title="Minimize / Expand">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                </button>
            </div>

            <nav class="sidebar-menu mt-3">
                <a href="{{ route('kasir.dashboard') }}" class="sidebar-item {{ Request::is('kasir') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                        <line x1="8" y1="21" x2="16" y2="21"></line>
                        <line x1="12" y1="17" x2="12" y2="21"></line>
                    </svg>
                    <span class="menu-teks">Input Transaksi</span>
                </a>
                <a href="{{ route('home') }}" class="sidebar-item" target="_blank">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    <span class="menu-teks">Lihat Website</span>
                </a>
            </nav>

            <div class="sidebar-akun">
                <div class="sidebar-profil-info">
                    <div class="sidebar-avatar-inisial" style="background: #2e7d32; color: #fff;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                    </div>
                    <div>
                        <div class="sidebar-profil-nama">{{ Auth::user()->name ?? 'Kasir' }}</div>
                        <div class="sidebar-profil-email">{{ Auth::user()->email ?? 'kasir@bisniscenter.com' }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <div class="konten-utama" id="kontenUtamaApp">
            <header class="top-bar-member shadow-sm bg-white border-bottom px-4 py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn-mobile-menu d-lg-none border-0 bg-transparent p-0" id="btnMobileMenu" title="Buka Menu" style="color: #233b33; width: 36px; height: 36px;">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h5 class="fw-bold text-dark mb-0">@yield('header_title', 'Kasir Penjualan')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none d-md-inline me-2"><i class="far fa-calendar-alt me-1" style="color: #233b33;"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle px-3 py-1 rounded-pill" id="dropdownUserKasir" data-bs-toggle="dropdown" aria-expanded="false" style="background: #f0f2f5; border: 1px solid #e4e6eb;">
                            <div class="sidebar-avatar-inisial header-avatar-circle me-2" style="width: 32px; height: 32px; font-size: 0.9rem; background: #2e7d32; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; flex-shrink: 0;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'K', 0, 1)) }}
                            </div>
                            <span class="fw-medium text-dark small me-1">{{ Auth::user()->name ?? 'Kasir' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2 p-2" aria-labelledby="dropdownUserKasir" style="border-radius: 12px; min-width: 200px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'Kasir' }}</div>
                                <div class="small text-muted mb-1">{{ Auth::user()->email ?? 'kasir@bisniscenter.com' }}</div>
                                <span class="badge bg-primary" style="font-size: 0.7rem;">KASIR TOKO</span>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2 rounded d-flex align-items-center gap-2">
                                        <i class="fas fa-sign-out-alt"></i> Keluar / Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

    </div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebarApp');
        const btnToggle = document.getElementById('btnToggleSidebar');
        const btnMobile = document.getElementById('btnMobileMenu');
        const backdrop = document.getElementById('sidebarBackdrop');
        const kontenUtama = document.getElementById('kontenUtamaApp');

        if (btnToggle) {
            btnToggle.addEventListener('click', function() {
                sidebar.classList.toggle('diminimalkan');
                if (kontenUtama) {
                    kontenUtama.classList.toggle('geser-mini');
                }
            });
        }

        if (btnMobile) {
            btnMobile.addEventListener('click', function() {
                sidebar.classList.toggle('buka-mobile');
                if (backdrop) {
                    backdrop.classList.toggle('aktif');
                }
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', function() {
                sidebar.classList.remove('buka-mobile');
                backdrop.classList.remove('aktif');
            });
        }
    });
    </script>
    @yield('scripts')
</body>
</html>
