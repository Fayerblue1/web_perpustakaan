@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="auth-container">
    <div class="form-card w-full">
        <div class="auth-icon-warp">
            <div class="auth-icon">📚</div>
            <h2 class="form-title mb-0">Masuk ke Website Perpustakaan</h2>
            <p class="auth-subtitle">Selamat datang kembali</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error">⚠️ {{ $errors->first() }}</div>            
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf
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

            <div class="auth-remember">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Ingat Saya</label>
            </div>

            <button type="submit" class="btn btn-primary auth-btn">Masuk</button>
        </form>

        <div class="form-footer mt-1-5">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>
    </div>
</div>
@endsection