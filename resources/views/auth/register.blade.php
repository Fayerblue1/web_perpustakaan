@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-container">
    <div class="form-card w-full">
        <div class="auth-icon-warp">
            <div class="auth-icon">✨</div>
            <h2 class="form-title mb-0">Buat Akun Baru</h2>
            <p class="auth-subtitle">Gabung dan Mulai mengelola buku favoritmu</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">⚠️ {{ $errors->first() }}</div>            
        @endif

        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="name" name="name" id="name" class="form-control" required value="{{ old('name') }}" placeholder="Nama kamu">
                @error('name')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required value="{{ old('email') }}" placeholder="contoh@gmail.com">
                @error('email')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="Masukkan kata sandi">
                @error('password')
                    <div class="form-error">⚠️ {{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required placeholder="Konfirmasi kata sandi">
            </div>

            <div class="auth-remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat Saya</label>
            </div>

            <button type="submit" class="btn btn-primary auth-btn">Masuk</button>
        </form>

        <div class="form-footer mt-1-5">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
    </div>
</div>
@endsection