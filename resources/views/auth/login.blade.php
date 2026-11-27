@extends('layouts.app')

@section('title', 'Masuk Akun : BookFable')

@section('content')
<div class="row justify-content-center align-items-center py-4" style="min-height: 75vh;">
    <div class="col-lg-9 col-xl-8">
        <div class="card overflow-hidden border-0" style="box-shadow: 0 12px 32px rgba(58, 38, 24, 0.14) !important;">
            <div class="row g-0">
                {{-- Left Page: Hardcover Bookplate Cover --}}
                <div class="col-md-5 p-4 p-lg-5 d-flex flex-column justify-content-between text-white"
                    style="background: #2B1E17; border-right: 6px solid #8C2D19;">
                    <div>
                        <span class="drawer-brass-plate mb-3 d-inline-block">EX-LIBRIS &bull; BOOKFABLE</span>
                        <h2 class="h3 fw-extrabold mb-2" style="color: #FBF8F3;">Pintu Masuk Ruang Pustaka</h2>
                        <p class="small mb-0 lh-lg" style="color: #DFD3C3;">
                            Selamat datang di lorong buku BookFable. Masuk dengan kartu akun Anda untuk melanjutkan pemesanan buku, melacak pengiriman, atau berdiskusi dengan pustakawan toko.
                        </p>
                    </div>

                    <div class="pt-4 mt-4 border-top border-light border-opacity-10 small font-monospace" style="color: #D8CBB8; font-size: 0.74rem;">
                        <div>JAM LAYANAN KATALOG</div>
                        <div class="fw-bold" style="color: #FBF8F3;">BUKA SETIAP HARI &bull; 24 JAM</div>
                    </div>
                </div>

                {{-- Right Page: Library Borrow/Sign-in Slip --}}
                <div class="col-md-7 p-4 p-lg-5" style="background: var(--paper-card);">
                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div>
                            <div class="small font-monospace text-primary fw-bold">FORMULIR KUNJUNGAN</div>
                            <h1 class="h4 fw-extrabold text-slate-900 mb-0">Masuk ke Akun Anda</h1>
                        </div>
                        <span class="brand-logo-box">
                            <i class="bi bi-book-half fs-5" aria-hidden="true"></i>
                        </span>
                    </div>

                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="login-email" class="form-label small fw-bold text-slate-700">Alamat Email Terdaftar</label>
                            <input id="login-email" type="email" name="email" class="form-control"
                                placeholder="email@example.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="login-password" class="form-label small fw-bold text-slate-700">Kata Sandi / Password</label>
                            <input id="login-password" type="password" name="password" class="form-control"
                                placeholder="Masukkan password akun Anda" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Buka Lorong Katalog
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center small text-slate-600" style="border-top-style: dashed !important;">
                        Belum memiliki Kartu Anggota?
                        <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Daftar Kartu Baru</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
