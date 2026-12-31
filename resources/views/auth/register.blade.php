@extends('layouts.auth')
@section('title', 'Daftar — IT Support Helpdesk')

@section('content')
<div class="auth-card register-card">
    <h1 class="auth-title">Buat Akun Baru</h1>
    <p class="auth-subtitle">Daftarkan akun untuk mengakses IT Support Helpdesk.</p>

    @php
        $confirmationError = 'Konfirmasi password tidak cocok.';
        $passwordErrors = array_diff($errors->get('password'), [$confirmationError]);
        $confirmationFailed = in_array($confirmationError, $errors->get('password'), true);
    @endphp

    <form action="{{ route('register.process') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="name">
                Nama Lengkap <span class="required-star">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap" autocomplete="name" required autofocus
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p id="name-error" class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">
                Email <span class="required-star">*</span>
            </label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                placeholder="nama@email.com" autocomplete="email" required
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">
                Kata Sandi <span class="required-star">*</span>
            </label>
            <div class="auth-password">
                <input type="password" id="password" name="password"
                    placeholder="Buat kata sandi" autocomplete="new-password" required
                    aria-describedby="password-error"
                    @if ($passwordErrors) aria-invalid="true" @endif>
                <button type="button" class="auth-toggle" aria-controls="password" aria-label="Tampilkan kata sandi">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <div id="password-error" class="auth-error" role="alert">{{ str_replace(
                ['Password', 'minimal harus'],
                ['Kata sandi', 'minimal'],
                implode("\n", $passwordErrors)
            ) }}</div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">
                Konfirmasi Kata Sandi <span class="required-star">*</span>
            </label>
            <div class="auth-password">
                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi" autocomplete="new-password" required
                    aria-describedby="password-match"
                    @if ($confirmationFailed) aria-invalid="true" @endif>
                <button type="button" class="auth-toggle" aria-controls="password_confirmation"
                    aria-label="Tampilkan konfirmasi kata sandi">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            <p id="password-match" class="password-match" role="status">{{ $confirmationFailed ? 'Konfirmasi kata sandi tidak sesuai.' : '' }}</p>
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
    const passwordError = document.getElementById('password-error');
    const confirmationInput = document.getElementById('password_confirmation');
    const matchStatus = document.getElementById('password-match');

    function updateMatch() {
        const confirmation = confirmationInput.value;
        const matches = confirmation === passwordInput.value;
        matchStatus.classList.toggle('rule-passed', matches);
        matchStatus.textContent = confirmation
            ? (matches ? 'Kata sandi cocok.' : 'Kata sandi tidak cocok.')
            : '';
        confirmationInput.removeAttribute('aria-invalid');
    }

    passwordInput.addEventListener('input', () => {
        passwordError.replaceChildren();
        passwordInput.removeAttribute('aria-invalid');
        updateMatch();
    });
    confirmationInput.addEventListener('input', updateMatch);

    passwordInput.addEventListener('invalid', event => {
        event.preventDefault();
        passwordError.textContent = 'Kata sandi wajib diisi.';
        passwordInput.setAttribute('aria-invalid', 'true');
        passwordInput.focus();
    });
    confirmationInput.addEventListener('invalid', event => {
        event.preventDefault();
        matchStatus.classList.remove('rule-passed');
        matchStatus.textContent = 'Konfirmasi kata sandi wajib diisi.';
        confirmationInput.setAttribute('aria-invalid', 'true');
        if (passwordInput.value) confirmationInput.focus();
    });

    // Laravel mengembalikan satu pesan untuk seluruh syarat regex setelah redirect.
    passwordInput.form.addEventListener('submit', event => {
        const password = passwordInput.value;
        const messages = [];
        if (Array.from(password).length < 8) messages.push('Kata sandi minimal 8 karakter.');
        if (!/[A-Z]/.test(password)) messages.push('Kata sandi harus mengandung huruf besar.');
        if (!/[a-z]/.test(password)) messages.push('Kata sandi harus mengandung huruf kecil.');
        if (!/[0-9]/.test(password)) messages.push('Kata sandi harus mengandung angka.');
        if (!/[^A-Za-z0-9]/.test(password)) messages.push('Kata sandi harus mengandung simbol.');

        const mismatch = confirmationInput.value !== password;
        if (!messages.length && !mismatch) return;

        event.preventDefault();
        passwordError.textContent = messages.join('\n');
        passwordInput.setAttribute('aria-invalid', String(messages.length > 0));
        confirmationInput.setAttribute('aria-invalid', String(mismatch));
        if (mismatch) {
            matchStatus.classList.remove('rule-passed');
            matchStatus.textContent = 'Konfirmasi kata sandi tidak sesuai.';
        }
        const firstInvalid = messages.length ? passwordInput : confirmationInput;
        firstInvalid.focus();
    });
</script>
@endsection
