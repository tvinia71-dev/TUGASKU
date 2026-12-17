@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — TugasKu')

@section('content')
<div class="top-bar">
    <div class="top-bar-left">
        <a href="{{ route('login') }}" class="back-btn" aria-label="Kembali ke halaman masuk">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
        </a>
        <h1 class="page-title">Reset Kata Sandi</h1>
    </div>
</div>

<p class="auth-subtitle">Masukkan NIM dan email terdaftar untuk membuat kata sandi baru</p>

<form method="POST" action="{{ route('password.reset.submit') }}">
    @csrf

    <div class="form-group">
        <label for="nim" class="form-label">NIM</label>
        <input id="nim"
               name="nim"
               type="text"
               class="form-control"
               placeholder="Nomor Induk Mahasiswa"
               value="{{ old('nim') }}"
               required>
    </div>

    <div class="form-group">
        <label for="email" class="form-label">Email</label>
        <input id="email"
               name="email"
               type="email"
               class="form-control"
               placeholder="nama@email.com"
               value="{{ old('email') }}"
               required>
    </div>

    <div class="form-group">
        <label for="password" class="form-label">Kata sandi baru</label>
        <input id="password"
               name="password"
               type="password"
               class="form-control"
               placeholder="Minimal 8 karakter"
               required>
    </div>

    <div class="form-group" style="margin-bottom: 24px;">
        <label for="password_confirmation" class="form-label">Konfirmasi kata sandi baru</label>
        <input id="password_confirmation"
               name="password_confirmation"
               type="password"
               class="form-control"
               placeholder="Ulangi kata sandi baru"
               required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Kata Sandi Baru</button>
</form>

<div class="auth-footer">
    Ingat kata sandi? <a href="{{ route('login') }}" class="text-link">Masuk</a>
</div>
@endsection
