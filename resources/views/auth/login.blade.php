<x-guest-layout>
<div class="login-wrapper">

    {{-- KIRI: Panel hijau dengan gambar sofa --}}
    <div class="login-panel">
        <div class="panel-content">
            <div class="panel-logo">
                <span class="panel-brand-name">Bisnis Center</span>
            </div>
            <div class="panel-image">
                <img src="{{ asset('assets/images/backpack-removebg-preview.png') }}" alt="Backpack" class="sofa-img">
                <div class="panel-dots"></div>
            </div>
            <div class="panel-text">
                <span class="panel-tagline">Kelola bisnis furniture Anda</span>
                <h2>Selamat datang<br>di <strong>Havent</strong></h2>
                <p>Sistem kasir & manajemen produk furniture modern, cepat, dan mudah digunakan.</p>
            </div>
        </div>
    </div>

    {{-- KANAN: Form login --}}
    <div class="login-form-side">
        <div class="login-form-wrapper">

            <div class="form-logo">
                <span class="form-brand-name">Bisnis Center</span>
            </div>

            <h1 class="form-title">Masuk ke Akun</h1>
            <p class="form-subtitle">Masukkan kredensial Anda untuk mengakses dashboard.</p>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="alert-status">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="field-group">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <i class="fa-regular fa-envelope"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="contoh@email.com"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div class="field-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="••••••••••"
                            required
                            autocomplete="current-password"
                        >
                        <button type="button" class="toggle-pass" onclick="togglePassword()" tabindex="-1">
                            <i class="fa-regular fa-eye" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                {{-- Remember + Forgot --}}
                <div class="form-options">
                    <label class="remember-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        <span>Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    @endif
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <span>Masuk</span>
                    <i class="fa-solid fa-arrow-right-long"></i>
                </button>
            </form>
        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
</x-guest-layout>
