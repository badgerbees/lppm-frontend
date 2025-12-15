@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <!-- Card Header -->
    <div class="card-header">
        <h3><i class="bi bi-shield-lock"></i> Lupa Password</h3>
        <p class="mb-0 mt-2" style="font-size: 0.9rem;">Atur ulang password Anda</p>
    </div>

    <!-- Card Body -->
    <div class="card-body">
        <p class="text-muted mb-4" style="font-size: 0.95rem;">
            Masukkan email terdaftar Anda dan kami akan mengirimkan link untuk mengatur ulang password.
        </p>

        <form class="needs-validation" novalidate>
            <!-- Email Field -->
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    class="form-control" 
                    id="email" 
                    placeholder="Masukkan email terdaftar" 
                    required
                >
                <div class="invalid-feedback">
                    Silakan masukkan email yang valid.
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-envelope-check"></i> Kirim Link Reset
            </button>

            <!-- Back to Login Link -->
            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <small><i class="bi bi-arrow-left"></i> Kembali ke login</small>
                </a>
            </div>
        </form>
    </div>

    <!-- Card Footer -->
    <div class="auth-footer">
        Ada masalah? <a href="#">Hubungi support</a>
    </div>
@endsection
