@extends('layouts.app')
@section('title', 'Akses Ditolak')

@section('content')
<div class="empty-state">
    <i class="fa-solid fa-ban" style="font-size:50px; color:#ef4444; margin-bottom:16px;"></i>
    <h2>403 — Akses Ditolak</h2>
    <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <a href="{{ url()->previous() }}" class="btn">Kembali</a>
</div>
@endsection
