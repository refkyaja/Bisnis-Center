@extends('layouts.admin')

@section('header_title', 'Pengaturan Sistem')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3 p-4">
            <h5 class="fw-bold text-dark mb-1"><i class="fas fa-cog me-2 text-primary"></i> Pengaturan Gemini AI</h5>
            <p class="small text-muted mb-4">Konfigurasi API Key untuk layanan rekomendasi kecerdasan buatan (Gemini AI) pada Bisnis Center.</p>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 small" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-3 small" role="alert">
                    <i class="fas fa-exclamation-triangle me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('admin.pengaturan.store') }}" method="POST" class="mb-3">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">Status API Key Saat Ini</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0" style="border-radius: 8px 0 0 8px;">
                            <i class="fas fa-key text-secondary"></i>
                        </span>
                        <input type="text" class="form-control bg-light border-start-0" value="{{ $hasKey ? $maskedKey : 'Belum Dikonfigurasi' }}" readonly style="height: 40px; font-size: 0.875rem; border-radius: 0 8px 8px 0;">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">Gemini API Key Baru</label>
                    <input type="password" name="gemini_api_key" class="form-control" placeholder="Masukkan Gemini API Key..." style="height: 40px; font-size: 0.875rem; border-radius: 8px;" required>
                    <div class="form-text small text-muted">API Key akan disimpan secara aman dan terenkripsi dalam database.</div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center px-4" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                    @if($hasKey)
                        <button type="submit" name="action" value="reset" class="btn btn-outline-danger fw-semibold d-inline-flex align-items-center justify-content-center px-3" style="height: 40px; font-size: 0.875rem; border-radius: 8px;" onclick="return confirm('Apakah Anda yakin ingin mereset API Key ke default?')">
                            <i class="fas fa-undo me-1"></i> Reset ke Default
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
