@extends('layouts.auth')
@section('title', 'Login — IT Helpdesk')

@section('content')
<div class="auth-card">
    <h2 class="auth-title">IT Support Helpdesk</h2>
    <p class="auth-subtitle">Masuk ke akun Anda</p>

    @if($errors->any())
        <div class="auth-alert">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" class="auth-form">
        @csrf

        <div class="form-group">
            <label for="email">
                Email <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-envelope"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@contoh.com"
                    required
                    autofocus
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password">
                Password <span class="required-star">*</span>
            </label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>
        </div>

        <button type="submit" class="auth-btn">Masuk</button>
    </form>

    <p class="auth-footer-text">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection
