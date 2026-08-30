<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/tiny-slider.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <title>Bisnis Center — Toko Peralatan Sekolah</title>
</head>

<body>

    <nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="Bisnis Center navigation bar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('assets/images/logo/Logo_sekolah.png') }}" alt="Bisnis Center Logo" class="brand-logo-icon">
                <span class="brand-logo-text">Bisnis Center<span class="text-warning">.</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarsFurni">
                <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
                    <li class="{{ Request::is('/') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="{{ Request::is('shop*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('shop') }}">Shop</a>
                    </li>
                    <li class="{{ Request::is('about*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('about') }}">About us</a>
                    </li>
                    <li class="{{ Request::is('services*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('services') }}">Services</a>
                    </li>
                    <li class="{{ Request::is('contact*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('contact') }}">Contact us</a>
                    </li>
                </ul>

                <ul class="custom-navbar-cta navbar-nav mb-2 mb-md-0 ms-lg-4 d-flex align-items-center flex-row gap-3">
                    <li id="navUserPublicItem">
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a class="nav-link d-flex align-items-center" href="{{ url('/admin') }}" id="linkUserNav" title="Dashboard Admin">
                                    <img src="{{ asset('assets/images/user.svg') }}" alt="User">
                                </a>
                            @else
                                <a class="nav-link d-flex align-items-center" href="{{ url('/kasir') }}" id="linkUserNav" title="Dashboard Kasir">
                                    <img src="{{ asset('assets/images/user.svg') }}" alt="User">
                                </a>
                            @endif
                        @else
                            <a class="nav-link d-flex align-items-center" href="{{ route('login') }}" id="linkUserNav" title="Masuk">
                                <img src="{{ asset('assets/images/user.svg') }}" alt="User">
                            </a>
                        @endauth
                    </li>
                    <li>
                        <a class="nav-link position-relative d-inline-flex align-items-center" href="{{ route('shop') }}">
                            <img src="{{ asset('assets/images/cart.svg') }}" alt="Cart">
                            <span class="badge-keranjang badge-merah" id="badgeKeranjang" style="display: none;">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-section">
        <div class="container relative">

            <div class="sofa-img">
                <img src="{{ asset('assets/images/tas-removebg-preview.png') }}" alt="Image" class="img-fluid">
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="subscription-form">
                        <h3 class="d-flex align-items-center"><span class="me-1"><img src="{{ asset('assets/images/envelope-outline.svg') }}" alt="Image" class="img-fluid"></span><span>Subscribe to Newsletter</span></h3>

                        <form action="#" class="row g-3">
                            <div class="col-auto">
                                <input type="text" class="form-control" placeholder="Enter your name">
                            </div>
                            <div class="col-auto">
                                <input type="email" class="form-control" placeholder="Enter your email">
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-primary">
                                    <span class="fa fa-paper-plane"></span>
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="mb-4 footer-logo-wrap">
                        <a href="{{ route('home') }}" class="footer-logo">
                            <img src="{{ asset('assets/images/logo/Logo_sekolah.png') }}" alt="Bisnis Center Logo" class="brand-logo-icon">
                            <span class="brand-logo-text">Bisnis Center<span class="text-warning">.</span></span>
                        </a>
                    </div>
                    <p class="mb-4">Bisnis Center adalah toko peralatan sekolah terpercaya yang menyediakan berbagai kebutuhan alat tulis, buku, dan sarana belajar sekolah secara lengkap.</p>

                    <ul class="list-unstyled custom-social">
                        <li><a href="#"><span class="fa fa-brands fa-facebook-f"></span></a></li>
                        <li><a href="#"><span class="fa fa-brands fa-twitter"></span></a></li>
                        <li><a href="#"><span class="fa fa-brands fa-instagram"></span></a></li>
                        <li><a href="#"><span class="fa fa-brands fa-linkedin"></span></a></li>
                    </ul>
                </div>

                <div class="col-lg-8">
                    <div class="row links-wrap">
                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('shop') }}">Shop Katalog</a></li>
                                <li><a href="{{ route('about') }}">About us</a></li>
                                <li><a href="{{ route('services') }}">Services</a></li>
                                <li><a href="{{ route('contact') }}">Contact us</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('shop') }}">Alat Tulis</a></li>
                                <li><a href="{{ route('shop') }}">Buku Pelajaran</a></li>
                                <li><a href="{{ route('shop') }}">Perlengkapan Belajar</a></li>
                                <li><a href="{{ route('shop') }}">Alat Ukur</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('login') }}">Masuk / Daftar</a></li>
                                <li><a href="{{ route('shop') }}">Katalog Belanja</a></li>
                                <li><a href="{{ route('ai') }}">Asisten AI</a></li>
                            </ul>
                        </div>

                        <div class="col-6 col-sm-6 col-md-3">
                            <ul class="list-unstyled">
                                <li><a href="{{ route('contact') }}">Pusat Bantuan</a></li>
                                <li><a href="{{ route('contact') }}">Syarat &amp; Ketentuan</a></li>
                                <li><a href="{{ route('contact') }}">Kebijakan Privasi</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            <div class="border-top copyright">
                <div class="row pt-4">
                    <div class="col-lg-6">
                        <p class="mb-2 text-center text-lg-start">Copyright &copy; Bisnis Center Sekolah. All Rights Reserved. &mdash; Designed with love by <a href="https://untree.co">Untree.co</a></p>
                    </div>

                    <div class="col-lg-6 text-center text-lg-end">
                        <ul class="list-unstyled d-inline-flex ms-auto">
                            <li class="me-4"><a href="#">Terms &amp; Conditions</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </footer>

    <div id="notifikasiToast" class="toast-notif"></div>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/tiny-slider.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>
    @yield('scripts')
</body>
</html>
