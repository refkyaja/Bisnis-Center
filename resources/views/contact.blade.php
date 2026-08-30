@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-5">
                <div class="intro-excerpt">
                    <h1>Hubungi Kami</h1>
                    <p class="mb-4">Punya pertanyaan seputar ketersediaan produk atau pemesanan grosir peralatan sekolah di Bisnis Center? Silakan kirimkan pesan kepada kami.</p>
                    <p><a href="{{ route('shop') }}" class="btn btn-secondary me-2">Mulai Belanja</a><a href="{{ route('about') }}" class="btn btn-white-outline">Tentang Kami</a></p>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-img-wrap" style="display: flex; justify-content: flex-end;">
                    <img src="{{ asset('assets/images/contact-us.svg') }}" class="img-fluid" alt="Contact Us" style="max-width: 70%;">
                </div>
            </div>
        </div>
    </div>
</div>

<div class="untree_co-section">
    <div class="container">
        <div class="block">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-8 pb-4">
                    <div class="row mb-5">
                        <div class="col-lg-4">
                            <div class="service no-shadow align-items-center link horizontal d-flex active" data-aos="fade-left" data-aos-delay="0">
                                <div class="service-icon color-1 mb-4">
                                    <i class="fas fa-map-marker-alt fa-2x"></i>
                                </div>
                                <div class="service-contents">
                                    <p>Jl. Soekarno-Hatta KM. 10, Jatisari, Kecamatan Buahbatu, Kota Bandung, Jawa Barat 40286.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="service no-shadow align-items-center link horizontal d-flex active" data-aos="fade-left" data-aos-delay="100">
                                <div class="service-icon color-1 mb-4">
                                    <i class="fas fa-envelope fa-2x"></i>
                                </div>
                                <div class="service-contents">
                                    <p>info@bisniscenter.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="service no-shadow align-items-center link horizontal d-flex active" data-aos="fade-left" data-aos-delay="200">
                                <div class="service-icon color-1 mb-4">
                                    <i class="fas fa-phone-alt fa-2x"></i>
                                </div>
                                <div class="service-contents">
                                    <p>(021) 1234-5678</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Terima kasih, pesan Anda telah terkirim!');">
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mb-3">
                                    <label class="text-black" for="fname">Nama Depan</label>
                                    <input type="text" class="form-control" id="fname" required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mb-3">
                                    <label class="text-black" for="lname">Nama Belakang</label>
                                    <input type="text" class="form-control" id="lname">
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label class="text-black" for="email">Alamat Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>

                        <div class="form-group mb-5">
                            <label class="text-black" for="message">Pesan</label>
                            <textarea class="form-control" id="message" cols="30" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary-hover-outline">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
