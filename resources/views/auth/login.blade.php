@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="card" style="width: 100%; max-width: 400px; padding: 40px;">
        <div class="text-center mb-4">
            <h2 class="title-glow" style="margin-bottom: 10px;">Selamat Datang!</h2>
            <p class="text-muted" style="font-size: 0.9rem;">Silakan masuk ke akun Anda</p>
        </div>

        @if($errors->any())
            <div style="background: rgba(255, 51, 102, 0.1); color: #ff3366; padding: 10px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 0.85rem; border: 1px solid rgba(255, 51, 102, 0.3);">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label class="form-label d-flex justify-content-between">
                    Password
                    <a href="#" class="text-primary" style="font-size: 0.8rem;">Lupa Password?</a>
                </label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Masuk</button>
        </form>

        <div class="text-center mt-4" style="font-size: 0.9rem;">
            Belum punya akun? <a href="/register" class="text-primary font-weight-bold">Daftar Sekarang</a>
        </div>
    </div>
</div>
@endsection
