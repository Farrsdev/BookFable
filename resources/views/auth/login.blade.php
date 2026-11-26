@extends('layouts.app')

@section('title', 'Masuk Akun : BookFable')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 72vh;">
    <div class="col-md-6 col-lg-4">
        <div class="card p-4 p-sm-5">
            <div class="text-center mb-4">
                <span class="brand-logo-box mb-3" style="width: 48px; height: 48px; border-radius: 10px;">
                    <i class="bi bi-book-half fs-4" aria-hidden="true"></i>
                </span>
                <h1 class="h4 fw-bold font-serif text-slate-900 mb-1">Selamat Datang di BookFable</h1>
                <p class="text-slate-600 small mb-0">
                    Masuk untuk memesan buku dari rak katalog dan mengelola riwayat bacaan Anda.
                </p>
            </div>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="login-email" class="form-label small fw-bold text-slate-700">Email</label>
                    <input id="login-email" type="email" name="email" class="form-control"
                        placeholder="email@example.com" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label for="login-password" class="form-label small fw-bold text-slate-700">Password</label>
                    <input id="login-password" type="password" name="password" class="form-control"
                        placeholder="Masukkan password akun Anda" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    Masuk ke BookFable
                </button>
            </form>

            <div class="mt-4 pt-3 border-top text-center small text-slate-600">
                Belum punya kartu anggota?
                <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Daftar Sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
