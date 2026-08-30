@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Peralatan Sekolah Lengkap. <span class="d-block">Belanja Mudah di Bisnis Center.</span></h1>
                    <p class="mb-4">Bisnis Center adalah platform toko sekolah yang menyediakan peralatan tulis, buku, dan sarana belajar terlengkap untuk siswa dan guru.</p>
                    <p><a href="{{ route('shop') }}" class="btn btn-secondary me-2">Mulai Belanja</a><a href="{{ route('about') }}" class="btn btn-white-outline">Pelajari Lebih Lanjut</a></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap">
                    <img src="{{ asset('assets/images/school-supplies.svg') }}" class="img-fluid" alt="Perlengkapan Sekolah">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="product-section">
    <div class="container">
        <div class="row">

            <div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
                <h2 class="mb-4 section-title">Rekomendasi Cerdas Pilihan AI.</h2>
                <p class="mb-4">Asisten AI kami menganalisis kebutuhan Anda untuk mencocokkan produk peralatan sekolah terbaik yang paling relevan.</p>
                <p><a href="{{ route('shop') }}" class="btn">Jelajahi Produk</a></p>
            </div>

            <div class="col-md-12 col-lg-9">
                <div class="row" id="berandaProdukWadah">
                    @forelse($produks as $produk)
                        <div class="col-12 col-sm-6 col-md-3 mb-5 mb-md-0">
                            <a class="product-item" href="{{ route('shop') }}">
                                <img src="{{ $produk->foto ? Storage::url($produk->foto) : asset('assets/images/placeholder-alattulis.png') }}" class="img-fluid product-thumbnail" alt="{{ $produk->nama }}">
                                <h3 class="product-title">{{ $produk->nama }}</h3>
                                <strong class="product-price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                                <span class="icon-cross">
                                    <img src="{{ asset('assets/images/cross.svg') }}" class="img-fluid">
                                </span>
                            </a>
                        </div>
                    @empty
                        <div class="col-12 col-sm-6 col-md-3 mb-5 mb-md-0">
                            <a class="product-item" href="{{ route('shop') }}">
                                <img src="{{ asset('assets/images/placeholder-alattulis.png') }}" class="img-fluid product-thumbnail">
                                <h3 class="product-title">Pensil 2B Joyko</h3>
                                <strong class="product-price">Rp 4.000</strong>
                                <span class="icon-cross">
                                    <img src="{{ asset('assets/images/cross.svg') }}" class="img-fluid">
                                </span>
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-6">
                <h2 class="section-title">Mengapa Memilih Bisnis Center</h2>
                <p>Kami menjamin kemudahan belanja, kualitas barang terbaik, serta pelayanan terpercaya bagi seluruh warga sekolah.</p>

                <div class="row my-5">
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/truck.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Pelayanan Cepat</h3>
                            <p>Proses transaksi kasir dan pengadaan barang sekolah dilakukan secara efektif tanpa hambatan.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/bag.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Produk Lengkap</h3>
                            <p>Menyediakan beragam alat tulis, buku pelajaran, dan sarana belajar sekolah lengkap.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/support.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Bantuan AI</h3>
                            <p>Fitur AI siap merekomendasikan perlengkapan sekolah yang paling pas dengan anggaran Anda.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/return.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Harga Terjangkau</h3>
                            <p>Harga kompetitif khusus ramah kantong bagi pelajar, mahasiswa, dan tenaga pendidik.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="img-wrap">
                    <img src="{{ asset('assets/images/why-choose-us-img.jpg') }}" alt="Image" class="img-fluid rounded-3">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
