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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <title>Panel Admin — Bisnis Center</title>
</head>

<body>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="tata-letak-aplikasi">

        <aside class="sidebar" id="sidebarApp">
            <div class="sidebar-kepala">
                <a class="sidebar-merek" href="{{ route('admin.dashboard') }}">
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
                <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ Request::is('admin') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span class="menu-teks">Dashboard</span>
                </a>
                <a href="{{ route('admin.produk') }}" class="sidebar-item {{ Request::is('admin/produk*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    </svg>
                    <span class="menu-teks">Kelola Produk</span>
                </a>
                <a href="{{ route('admin.transaksi') }}" class="sidebar-item {{ Request::is('admin/transaksi*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    <span class="menu-teks">Riwayat Transaksi</span>
                </a>
                <a href="{{ route('admin.kasir') }}" class="sidebar-item {{ Request::is('admin/kasir*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span class="menu-teks">Kelola Kasir</span>
                </a>
                <a href="{{ route('admin.laporan') }}" class="sidebar-item {{ Request::is('admin/laporan*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                    <span class="menu-teks">Laporan Penjualan</span>
                </a>
                <a href="{{ route('admin.pengaturan') }}" class="sidebar-item {{ Request::is('admin/pengaturan*') ? 'aktif' : '' }}">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <span class="menu-teks">Pengaturan</span>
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
                    <div class="sidebar-avatar-inisial" style="background: #ab47bc; color: #fff;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <div class="sidebar-profil-nama">{{ Auth::user()->name ?? 'Admin Bisnis Center' }}</div>
                        <div class="sidebar-profil-email">{{ Auth::user()->email ?? 'admin@bisniscenter.com' }}</div>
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
                    <h5 class="fw-bold text-dark mb-0">@yield('header_title', 'Dashboard Admin')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted d-none d-md-inline me-2"><i class="far fa-calendar-alt me-1" style="color: #233b33;"></i> {{ now()->translatedFormat('l, d F Y') }}</span>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle px-3 py-1 rounded-pill" id="dropdownUserAdmin" data-bs-toggle="dropdown" aria-expanded="false" style="background: #f0f2f5; border: 1px solid #e4e6eb;">
                            <div class="sidebar-avatar-inisial header-avatar-circle me-2" style="width: 32px; height: 32px; font-size: 0.9rem; background: #ab47bc; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; flex-shrink: 0;">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="fw-medium text-dark small me-1">{{ Auth::user()->name ?? 'Admin Bisnis Center' }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border shadow-sm mt-2 p-2" aria-labelledby="dropdownUserAdmin" style="min-width: 210px; border-radius: 8px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-semibold text-dark small">{{ Auth::user()->name ?? 'Admin Bisnis Center' }}</div>
                                <div class="text-muted small" style="font-size: 0.78rem;">{{ Auth::user()->email ?? 'admin@bisniscenter.com' }}</div>
                            </li>
                            <li>
                                <a href="{{ route('profile') }}" class="dropdown-item py-2 small text-dark d-flex align-items-center gap-2 rounded">
                                    <i class="fas fa-user-circle text-secondary"></i> Halaman Profil
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 small text-danger d-flex align-items-center gap-2 rounded">
                                        <i class="fas fa-sign-out-alt"></i> Logout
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
