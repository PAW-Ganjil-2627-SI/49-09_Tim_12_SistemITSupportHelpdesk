@extends('layouts.auth')
@section('title', 'Masuk — IT Support Helpdesk')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Masuk</h1>
    <p class="auth-subtitle">Masuk ke akun IT Support Helpdesk Anda.</p>

    @php
        $loginFailed = $errors->first('email') === 'Email atau password salah.';
    @endphp

    @if ($loginFailed)
        <div class="auth-alert" role="alert">Email atau kata sandi salah.</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="email">
                Email <span class="required-star">*</span>
            </label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="nama@email.com"
                autocomplete="username"
                @if ($errors->has('email') && !$loginFailed)
                    aria-invalid="true" aria-describedby="email-error"
                @endif
                required
                autofocus
            >
            @if ($errors->has('email') && !$loginFailed)
                <p id="email-error" class="auth-error">{{ $errors->first('email') }}</p>
            @endif
        </div>

        <div class="form-group">
            <label for="password">
                Kata Sandi <span class="required-star">*</span>
            </label>
            <div class="auth-password">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    autocomplete="current-password"
                    @error('password')
                        aria-invalid="true" aria-describedby="password-error"
                    @enderror
                    required
                >
                <button type="button" class="auth-toggle" aria-controls="password" aria-label="Tampilkan kata sandi">
                    <i class="fa-solid fa-eye" aria-hidden="true"></i>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="auth-error">{{ str_replace('Password', 'Kata sandi', $message) }}</p>
            @enderror
        </div>

        <button type="submit" class="auth-btn">Masuk</button>
    </form>

    <p class="auth-footer-text">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>

@endsection
