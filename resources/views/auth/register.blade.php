@extends('layouts.auth')
@section('title', 'Daftar — IT Helpdesk')

@section('content')
<div class="auth-card">
    <h2 class="auth-title">Buat Akun Baru</h2>
    <p class="auth-subtitle">Bergabung dengan IT Helpdesk</p>

    @if($errors->any())
        <div class="auth-alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('register.process') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="name">
                Nama Lengkap <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-user"></i>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Nama Anda" required autofocus>
            </div>
        </div>

        <div class="form-group">
            <label for="email">
                Email <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password">
                Password <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password"
                    placeholder="Buat password" required
                    minlength="8">
            </div>

            <div class="password-requirements">
                <p>Password harus memenuhi syarat berikut:</p>
                <ul>
                    <li id="rule-length">* Minimal 8 karakter</li>
                    <li id="rule-upper">* Mengandung huruf besar (A-Z)</li>
                    <li id="rule-lower">* Mengandung huruf kecil (a-z)</li>
                    <li id="rule-number">* Mengandung angka (0-9)</li>
                    <li id="rule-symbol">* Mengandung simbol (!@#$%^&*)</li>
                </ul>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Konfirmasi Password <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password" required>
            </div>
        </div>

        <button type="submit" class="auth-btn">Daftar</button>
    </form>

    <p class="auth-footer-text">
        Sudah punya akun?
        <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
</div>

<script>
    const passwordInput = document.getElementById('password');

    passwordInput.addEventListener('input', function () {
        const password = this.value;

        const rules = {
            'rule-length': password.length >= 8,
            'rule-upper': /[A-Z]/.test(password),
            'rule-lower': /[a-z]/.test(password),
            'rule-number': /[0-9]/.test(password),
            'rule-symbol': /[^A-Za-z0-9]/.test(password)
        };

        Object.entries(rules).forEach(([id, passed]) => {
            const element = document.getElementById(id);
            element.textContent =
                (passed ? '✓ ' : '✗ ') + element.textContent.substring(2);

            element.classList.toggle('rule-passed', passed);
        });
    });
</script>
@endsection
