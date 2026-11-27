@extends('layouts.app')

@section('title', 'Edit Buku : BookFable')

@section('content')
<div class="bookshop-signboard p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <span class="drawer-brass-plate mb-1 d-inline-block">PEMBARUAN ARSIP PUSTAKA</span>
        <h1 class="h3 fw-extrabold text-slate-900 mb-0">Edit Data Buku: <span class="text-gradient-brand">{{ $book->judul }}</span></h1>
    </div>
    <a href="{{ route('books.index') }}" class="btn btn-soft-secondary btn-sm">
        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Rak Katalog
    </a>
</div>

<form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Two-Column Bookseller Curation Layout --}}
    <div class="row g-4 align-items-start">
        {{-- Left Column: Manuscript Identity & Synopsis --}}
        <div class="col-lg-8">
            <div class="card p-4">
                <div class="border-bottom pb-2 mb-3">
                    <span class="small font-monospace fw-bold text-primary">BAGIAN I &bull; IDENTITAS NASKAH &amp; SINOPSIS</span>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="edit-judul" class="form-label fw-bold small text-slate-700">Judul Lengkap Buku <span class="text-danger">*</span></label>
                        <input id="edit-judul" type="text" name="judul" class="form-control" maxlength="100"
                            value="{{ old('judul', $book->judul) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit-penulis" class="form-label fw-bold small text-slate-700">Penulis / Pengarang <span class="text-danger">*</span></label>
                        <input id="edit-penulis" type="text" name="penulis" class="form-control" maxlength="60"
                            value="{{ old('penulis', $book->penulis) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit-penerbit" class="form-label fw-bold small text-slate-700">Rumah Penerbit <span class="text-danger">*</span></label>
                        <input id="edit-penerbit" type="text" name="penerbit" class="form-control" maxlength="60"
                            value="{{ old('penerbit', $book->penerbit) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="edit-isbn" class="form-label fw-bold small text-slate-700">Nomor ISBN</label>
                        <input id="edit-isbn" type="text" name="isbn" class="form-control font-monospace" maxlength="17"
                            value="{{ old('isbn', $book->isbn) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="edit-tahun" class="form-label fw-bold small text-slate-700">Tahun Terbit</label>
                        <input id="edit-tahun" type="number" name="tahun_terbit" class="form-control font-monospace"
                            value="{{ old('tahun_terbit', $book->tahun_terbit) }}" min="1000" max="{{ date('Y') }}">
                    </div>

                    <div class="col-12">
                        <label for="edit-sinopsis" class="form-label fw-bold small text-slate-700">Sinopsis &amp; Deskripsi Buku</label>
                        <textarea id="edit-sinopsis" name="sinopsis" rows="5" class="form-control" maxlength="1000">{{ old('sinopsis', $book->sinopsis) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Shelf Classification, Pricing Tag & 3D Cover Preview --}}
        <div class="col-lg-4">
            <div class="ex-libris-card">
                <div class="border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                    <span class="small font-monospace fw-bold text-primary">BAGIAN II &bull; RAK &amp; SAMPUL</span>
                    <span class="drawer-brass-plate">EDISI</span>
                </div>

                @if($book->cover)
                    <div class="mb-3 text-center p-3 rounded-3 border" style="background: var(--paper-warm);">
                        <div class="book-cover-wrapper mx-auto" style="max-width: 125px;">
                            <div class="book-cover-inner">
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover {{ $book->judul }}" class="book-cover-img" width="125" height="166">
                            </div>
                        </div>
                        <div class="small text-slate-600 mt-2" style="font-size: 0.72rem;">Sampul Terpasang Saat Ini</div>
                    </div>
                @endif

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="edit-category" class="form-label fw-bold small text-slate-700 mb-0">Laci Kategori</label>
                        <button type="button" class="btn btn-link btn-sm p-0 fw-semibold text-decoration-none"
                            data-bs-toggle="modal" data-bs-target="#categoryModal">
                            <i class="bi bi-plus-circle-fill me-1" aria-hidden="true"></i>Kelola Kategori
                        </button>
                    </div>
                    <div class="input-group">
                        <select id="edit-category" name="category_id" class="form-select">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $book->category_id) == $cat->id)>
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
                    <label for="edit-harga" class="form-label fw-bold small text-slate-700">Harga Jual (Rp) <span class="text-danger">*</span></label>
                    <input id="edit-harga" type="number" name="harga" class="form-control"
                        value="{{ old('harga', $book->harga) }}" min="0"
                        oninput="if(this.value < 0) this.value = 0;"
                        required>
                </div>

                <div class="mb-3">
                    <label for="edit-stok" class="form-label fw-bold small text-slate-700">Stok Tersedia <span class="text-danger">*</span></label>
                    <input id="edit-stok" type="number" name="stok" class="form-control"
                        value="{{ old('stok', $book->stok) }}" min="0"
                        oninput="if(this.value < 0) this.value = 0;"
                        required>
                    <div class="form-text">Stok tidak boleh minus (minimal 0).</div>
                </div>

                <div class="mb-4">
                    <label for="edit-cover" class="form-label fw-bold small text-slate-700">Ganti Sampul Buku (Opsional)</label>
                    <input id="edit-cover" type="file" name="cover" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary py-2">
                        <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('books.index') }}" class="btn btn-soft-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

@include('admin.books.partials.category-modal')
@endsection
