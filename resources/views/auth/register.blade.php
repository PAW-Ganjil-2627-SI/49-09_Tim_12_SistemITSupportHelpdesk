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
            <label for="name">Nama Lengkap</label>
            <div class="input-icon">
                <i class="fa-solid fa-user"></i>
                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama Anda" required autofocus>
            </div>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <div class="input-icon">
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
            </div>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Min. 6 karakter" required>
            </div>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="input-icon">
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
            </div>
        </div>
        <button type="submit" class="auth-btn">Daftar</button>
    </form>
    <p class="auth-footer-text">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
</div>
@endsection
