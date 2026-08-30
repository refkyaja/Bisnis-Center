@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Layanan Kami</h1>
                    <p class="mb-4">Bisnis Center menyediakan berbagai layanan unggulan untuk mempermudah pengadaan dan pembelian peralatan sekolah bagi siswa, guru, dan wirausaha sekolah.</p>
                    <p><a href="{{ route('shop') }}" class="btn btn-secondary me-2">Mulai Belanja</a><a href="{{ route('about') }}" class="btn btn-white-outline">Tentang Kami</a></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap" style="display: flex; justify-content: flex-end;">
                    <img src="{{ asset('assets/images/services.svg') }}" class="img-fluid" alt="Services" style="max-width: 75%;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="why-choose-section">
    <div class="container">
        <div class="row my-5">
            <div class="col-6 col-md-6 col-lg-3 mb-4">
                <div class="feature">
                    <div class="icon">
                        <img src="{{ asset('assets/images/bag.svg') }}" alt="Image" class="imf-fluid">
                    </div>
                    <h3>Penjualan Alat Tulis</h3>
                    <p>Menyediakan pulpen, pensil, spidol, dan alat tulis kantor berkualitas tinggi.</p>
                </div>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-4">
                <div class="feature">
                    <div class="icon">
                        <img src="{{ asset('assets/images/support.svg') }}" alt="Image" class="imf-fluid">
                    </div>
                    <h3>Penyediaan Buku Sekolah</h3>
                    <p>Buku tulis, buku gambar, serta modul pelajaran terlengkap untuk semua tingkatan.</p>
                </div>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-4">
                <div class="feature">
                    <div class="icon">
                        <img src="{{ asset('assets/images/truck.svg') }}" alt="Image" class="imf-fluid">
                    </div>
                    <h3>Pemesanan Grosir</h3>
                    <p>Layanan pemesanan perlengkapan sekolah dalam jumlah besar khusus kelas dan organisasi.</p>
                </div>
            </div>

            <div class="col-6 col-md-6 col-lg-3 mb-4">
                <div class="feature">
                    <div class="icon">
                        <img src="{{ asset('assets/images/return.svg') }}" alt="Image" class="imf-fluid">
                    </div>
                    <h3>Rekomendasi AI Smart</h3>
                    <p>Gunakan teknologi AI untuk menemukan paket hemat produk sekolah secara otomatis.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="product-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">Produk Pilihan Hari Ini.</h2>
                <p class="mb-4">Dapatkan perlengkapan sekolah berkualitas dengan penawaran harga menarik.</p>
                <p><a href="{{ route('shop') }}" class="btn">Lihat Semua Katalog</a></p>
            </div>
            <div class="col-md-12 col-lg-9">
                <div class="row">
                    @forelse($produks as $p)
                        <div class="col-12 col-sm-6 col-md-3 mb-5 mb-md-0">
                            <a class="product-item" href="{{ route('shop') }}">
                                <img src="{{ $p->foto ? Storage::url($p->foto) : asset('assets/images/placeholder-alattulis.png') }}" class="img-fluid product-thumbnail">
                                <h3 class="product-title">{{ $p->nama }}</h3>
                                <strong class="product-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</strong>
                                <span class="icon-cross">
                                    <img src="{{ asset('assets/images/cross.svg') }}" class="img-fluid">
                                </span>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 text-center py-4 text-muted">
                            Belum ada produk ditampilkan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
