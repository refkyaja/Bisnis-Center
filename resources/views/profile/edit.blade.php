@extends(Auth::user()->role === 'admin' ? 'layouts.admin' : (Auth::user()->role === 'kasir' ? 'layouts.kasir' : 'layouts.app'))

@section('header_title', 'Profil Pengguna')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 p-4 text-center bg-white">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 80px; height: 80px; border-radius: 50%; background: #3b5d50; color: #ffffff; font-size: 2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                
                <div class="d-flex justify-content-center">
                    @if($user->role === 'admin')
                        <span class="badge bg-danger px-3 py-2 rounded-pill">ADMINISTRATOR</span>
                    @elseif($user->role === 'kasir')
                        <span class="badge bg-primary px-3 py-2 rounded-pill">KASIR TOKO</span>
                    @else
                        <span class="badge bg-success px-3 py-2 rounded-pill">MEMBER AKTIF</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2">Informasi Akun</h6>
                
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Profil berhasil diperbarui.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label small text-muted">Email / Username</label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn text-white fw-semibold px-4 py-2 rounded-3 border-0" style="background-color: #3b5d50;">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
