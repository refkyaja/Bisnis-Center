@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Tentang Kami</h1>
                    <p class="mb-4">Bisnis Center adalah pusat penyediaan peralatan dan perlengkapan sekolah terpercaya untuk mendukung kegiatan belajar mengajar siswa dan guru secara optimal.</p>
                    <p><a href="{{ route('shop') }}" class="btn btn-secondary me-2">Mulai Belanja</a><a href="{{ route('services') }}" class="btn btn-white-outline">Layanan Kami</a></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap" style="display:flex; justify-content:flex-end; align-items:center;">
                    <img src="{{ asset('assets/images/about-us.svg') }}" class="img-fluid" alt="About Us" style="max-width: 80%;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="why-choose-section">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Mengapa Memilih Bisnis Center?</h2>
                <p>Kami hadir untuk memberikan kemudahan akses peralatan sekolah berkualitas tinggi dengan harga yang terjangkau bagi seluruh warga sekolah.</p>

                <div class="row my-5">
                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/truck.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Pelayanan Instan</h3>
                            <p>Proses transaksi kasir yang cepat dan efisien tanpa perlu mengantre lama.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/bag.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Produk Lengkap</h3>
                            <p>Menyediakan beragam pilihan alat tulis, buku, alat ukur, hingga perlengkapan sekolah.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/support.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Bantuan AI Rekomendasi</h3>
                            <p>Dapatkan rekomendasi produk sekolah terbaik dari asisten pintar AI kami.</p>
                        </div>
                    </div>

                    <div class="col-6 col-md-6">
                        <div class="feature">
                            <div class="icon">
                                <img src="{{ asset('assets/images/return.svg') }}" alt="Image" class="imf-fluid">
                            </div>
                            <h3>Harga Terjangkau</h3>
                            <p>Harga kompetitif khusus untuk siswa, guru, dan staf sekolah.</p>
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

<div class="untree_co-section" style="padding-bottom: 8rem;">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-5 mx-auto text-center">
                <h2 class="section-title">Tim Pengelola Bisnis Center</h2>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <img src="{{ asset('assets/images/person_1.jpg') }}" class="img-fluid mb-4 rounded-circle" alt="Tim 1" style="width: 150px; height: 150px; object-fit: cover;">
                <h3><a href="#">Ahmad Fauzi</a></h3>
                <span class="d-block position mb-3">Manajer Bisnis Center</span>
                <p>Bertanggung jawab atas pengelolaan inventaris barang dan operasional harian toko sekolah.</p>
            </div>

            <div class="col-12 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <img src="{{ asset('assets/images/person_2.jpg') }}" class="img-fluid mb-4 rounded-circle" alt="Tim 2" style="width: 150px; height: 150px; object-fit: cover;">
                <h3><a href="#">Siti Nurhaliza</a></h3>
                <span class="d-block position mb-3">Kepala Kasir</span>
                <p>Mengelola pencatatan transaksi penjualan harian dan layanan konsumen sekolah.</p>
            </div>

            <div class="col-12 col-md-6 col-lg-4 mb-5 mb-lg-0">
                <img src="{{ asset('assets/images/person_3.jpg') }}" class="img-fluid mb-4 rounded-circle" alt="Tim 3" style="width: 150px; height: 150px; object-fit: cover;">
                <h3><a href="#">Budi Pratama</a></h3>
                <span class="d-block position mb-3">Stokis &amp; Pengadaan</span>
                <p>Memastikan ketersediaan pasokan peralatan sekolah dan pengadaan barang terjamin.</p>
            </div>
        </div>
    </div>
</div>
@endsection
