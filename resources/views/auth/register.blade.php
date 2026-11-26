@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan : BookFable')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h1 class="h3 fw-bold font-serif mb-1">Daftar Kartu Anggota</h1>
                <p class="text-secondary small mb-4">Buat akun pelanggan untuk mulai memesan buku dari rak katalog BookFable.</p>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="reg-name" class="form-label fw-medium">Nama Lengkap</label>
                        <input id="reg-name" type="text" name="name" maxlength="50"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Nama Lengkap Anda"
                            value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-telepon" class="form-label fw-medium">No. WhatsApp / Telepon</label>
                        <input id="reg-telepon" type="text" name="telepon"
                            class="form-control @error('telepon') is-invalid @enderror"
                            placeholder="0812xxxxxxxx"
                            inputmode="numeric" pattern="\d{10,13}" minlength="10" maxlength="13"
                            oninput="this.value = this.value.replace(/\D/g, '')"
                            title="Nomor telepon harus angka 10-13 digit"
                            value="{{ old('telepon') }}" required>
                        @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-nik" class="form-label fw-medium">NIK (16 Digit)</label>
                        <input id="reg-nik" type="text" name="nik"
                            class="form-control @error('nik') is-invalid @enderror"
                            placeholder="16 digit Nomor Induk Kependudukan"
                            inputmode="numeric" pattern="\d{16}" minlength="16" maxlength="16"
                            oninput="this.value = this.value.replace(/\D/g, '')"
                            title="NIK harus 16 digit"
                            value="{{ old('nik') }}" required>
                        @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-email" class="form-label fw-medium">Email</label>
                        <input id="reg-email" type="email" name="email" maxlength="80"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="email@example.com"
                            value="{{ old('email') }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="reg-password" class="form-label fw-medium">Password</label>
                        <input id="reg-password" type="password" name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Min. 8 karakter (huruf, angka & simbol)"
                            minlength="8"
                            pattern="(?=.*[A-Za-z])(?=.*\d)(?=.*[^A-Za-z\d\s]).{8,}"
                            title="Password minimal 8 karakter dan wajib mengandung kombinasi huruf, angka, serta simbol"
                            required>
                        <div class="form-text small">Wajib kombinasi minimal 8 karakter: huruf, angka, dan simbol (misal: <code>@</code>, <code>#</code>, <code>!</code>).</div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="reg-password-confirm" class="form-label fw-medium">Konfirmasi Password</label>
                        <input id="reg-password-confirm" type="password" name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i> Daftar Sekarang
                    </button>
                </form>

                <p class="mt-3 mb-0 text-center small">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-primary">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
