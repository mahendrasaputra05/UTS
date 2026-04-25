@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card" style="width: 100%; max-width: 450px; padding: 40px;">
        <div class="text-center mb-4">
            <h2 class="title-glow" style="margin-bottom: 10px;">Buat Akun Baru</h2>
            <p class="text-muted" style="font-size: 0.9rem;">Bergabunglah dan nikmati topup yang mudah!</p>
        </div>

        @if($errors->any())
            <div style="background: rgba(255, 51, 102, 0.1); color: #ff3366; padding: 10px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 0.85rem; border: 1px solid rgba(255, 51, 102, 0.3);">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama..." required value="{{ old('name') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email..." required value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Buat password..." required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password..." required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Daftar</button>
        </form>

        <div class="text-center mt-4" style="font-size: 0.9rem;">
            Sudah punya akun? <a href="/login" class="text-primary font-weight-bold">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
