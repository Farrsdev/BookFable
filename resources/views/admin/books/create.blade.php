@extends('layouts.app')

@section('title', 'Tambah Buku Baru : BookFable')

@section('content')
<div class="bookshop-signboard p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <span class="drawer-brass-plate mb-1 d-inline-block">FORMULIR REGISTRASI PUSTAKA</span>
        <h1 class="h3 fw-extrabold text-slate-900 mb-0">Tambah Edisi Buku ke Rak</h1>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-soft-secondary btn-sm">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Rak Katalog
    </a>
</div>

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- Two-Column Bookseller Curation Layout (Different from Chelf's single stacked card) --}}
    <div class="row g-4 align-items-start">
        {{-- Left Column: Manuscript Identity & Synopsis --}}
        <div class="col-lg-8">
            <div class="card p-4">
                <div class="border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                    <span class="small font-monospace fw-bold text-primary">BAGIAN I &bull; IDENTITAS NASKAH &amp; SINOPSIS</span>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="create-judul" class="form-label fw-bold small text-slate-700">Judul Lengkap Buku <span class="text-danger">*</span></label>
                        <input id="create-judul" type="text" name="judul" class="form-control" maxlength="100"
                            placeholder="Ketik judul lengkap edisi buku" value="{{ old('judul') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="create-penulis" class="form-label fw-bold small text-slate-700">Penulis / Pengarang <span class="text-danger">*</span></label>
                        <input id="create-penulis" type="text" name="penulis" class="form-control" maxlength="60"
                            placeholder="Nama pengarang" value="{{ old('penulis') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="create-penerbit" class="form-label fw-bold small text-slate-700">Rumah Penerbit <span class="text-danger">*</span></label>
                        <input id="create-penerbit" type="text" name="penerbit" class="form-control" maxlength="60"
                            placeholder="Nama penerbit" value="{{ old('penerbit') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="create-isbn" class="form-label fw-bold small text-slate-700">Nomor ISBN-13 <span class="text-danger">*</span></label>
                        <input id="create-isbn" type="text" name="isbn" class="form-control font-monospace"
                            placeholder="978-623-95545-6-9" pattern="[0-9]+(-[0-9]+)*" maxlength="17"
                            value="{{ old('isbn') }}" required>
                        <div class="form-text">13 digit angka (tanda hubung diperbolehkan).</div>
                    </div>

                    <div class="col-md-6">
                        <label for="create-tahun" class="form-label fw-bold small text-slate-700">Tahun Terbit <span class="text-danger">*</span></label>
                        <input id="create-tahun" type="number" name="tahun_terbit" class="form-control font-monospace"
                            value="{{ old('tahun_terbit', date('Y')) }}" min="1000" max="{{ date('Y') }}" required>
                    </div>

                    <div class="col-12">
                        <label for="create-sinopsis" class="form-label fw-bold small text-slate-700">Sinopsis &amp; Catatan Kurasi <span class="text-danger">*</span></label>
                        <textarea id="create-sinopsis" name="sinopsis" rows="5" class="form-control" maxlength="1000"
                            placeholder="Ringkasan isi buku untuk ditampilkan pada kartu detail katalog toko..." required>{{ old('sinopsis') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Shelf Classification, Pricing Tag & Cover Frame --}}
        <div class="col-lg-4">
            <div class="ex-libris-card">
                <div class="border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                    <span class="small font-monospace fw-bold text-primary">BAGIAN II &bull; KLASIFIKASI &amp; HARGA</span>
                    <span class="drawer-brass-plate">RAK</span>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="create-category" class="form-label fw-bold small text-slate-700 mb-0">Laci Kategori <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none"
                            data-bs-toggle="modal" data-bs-target="#categoryModal">
                            <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Kelola Kategori
                        </button>
                    </div>
                    <div class="input-group">
                        <select id="create-category" name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                    {{ $cat->nama }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" class="btn btn-soft-primary"
                            data-bs-toggle="modal" data-bs-target="#categoryModal"
                            title="Buka Modal Kelola Kategori">
                            <i class="bi bi-tags-fill" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="create-harga" class="form-label fw-bold small text-slate-700">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input id="create-harga" type="number" name="harga" class="form-control"
                        value="{{ old('harga') }}" placeholder="Contoh: 75000" min="0"
                        oninput="if(this.value < 0) this.value = 0;"
                        required>
                </div>

                <div class="mb-3">
                    <label for="create-stok" class="form-label fw-bold small text-slate-700">Stok Awal Buku <span class="text-danger">*</span></label>
                    <input id="create-stok" type="number" name="stok" class="form-control"
                        value="{{ old('stok', 10) }}" min="0"
                        oninput="if(this.value < 0) this.value = 0;"
                        required>
                    <div class="form-text">Stok tidak boleh minus (minimal 0).</div>
                </div>

                <div class="mb-4 p-3 rounded-3 border" style="background: var(--paper-warm);">
                    <label for="create-cover" class="form-label fw-bold small text-slate-700">Unggah Sampul Buku <span class="text-danger">*</span></label>
                    <input id="create-cover" type="file" name="cover" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" required>
                    <small class="text-secondary d-block mt-1" style="font-size: 0.74rem;">Format JPG, PNG, atau WEBP (Maks 2 MB).</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i> Simpan Buku ke Rak
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-soft-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

@include('admin.books.partials.category-modal')
@endsection
