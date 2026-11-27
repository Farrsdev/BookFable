@php
    $gradientClass = 'cover-gradient-' . (($book->category_id ?? $book->id) % 4);
    $soldCount = (int) ($book->terjual_count ?? 0);
    $inUserCart = auth()->check()
        && auth()->user()->role === 'user'
        && auth()->user()->carts()->where('book_id', $book->id)->exists();
@endphp

<div class="col pb-2">
    <div class="card book-card h-100 d-flex flex-column">
        {{-- 3D Hardcover Book with Page Thickness & Hanging Bookmark Ribbon --}}
        <div class="book-cover-wrapper mb-1" data-bs-toggle="modal" data-bs-target="#bookDetailModal-{{ $book->id }}">
            {{-- Hanging Bookmark Ribbon Status --}}
            @if($inUserCart)
                <div class="bookmark-ribbon ribbon-cart" title="Sudah di Keranjang">
                    <i class="bi bi-basket2-fill d-block mb-1" aria-hidden="true"></i>
                    KERANJANG
                </div>
            @elseif($book->stok > 0)
                <div class="bookmark-ribbon" title="Stok Tersedia: {{ $book->stok }} Buku">
                    STOK<br>{{ $book->stok }}
                </div>
            @else
                <div class="bookmark-ribbon ribbon-empty" title="Stok Habis">
                    HABIS
                </div>
            @endif

            <div class="book-cover-inner">
                @if($book->cover)
                    <img src="{{ asset('storage/' . $book->cover) }}" class="book-cover-img"
                        width="300" height="400"
                        alt="Cover {{ $book->judul }}">
                @else
                    <div class="cover-placeholder {{ $gradientClass }}">
                        <div class="d-flex justify-content-between align-items-center opacity-75 pe-5">
                            <span class="small fw-bold font-monospace" style="font-size: 0.68rem; letter-spacing: 0.06em;">
                                RAK {{ $book->category->kode_ddc ?? '000' }}
                            </span>
                        </div>
                        <div class="my-auto py-2">
                            <div class="fw-extrabold line-clamp-3 lh-sm mb-2" style="font-size: 1.02rem;">
                                {{ $book->judul }}
                            </div>
                            <div class="small fw-medium opacity-75 text-truncate">
                                {{ $book->penulis }}
                            </div>
                        </div>
                        <div class="small opacity-75 border-top border-light border-opacity-25 pt-2 d-flex justify-content-between align-items-center" style="font-size: 0.7rem;">
                            <span class="font-monospace">{{ $book->tahun_terbit ?? 'EDISI CETAK' }}</span>
                            <span>Buka Buku</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Ex-Libris Catalog Card Information --}}
        <div class="px-1 pt-3 pb-1 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center gap-1 mb-2">
                <span class="rack-badge text-truncate" title="Kategori Rak">
                    <i class="bi bi-bookmark-fill text-primary" aria-hidden="true"></i>
                    {{ $book->category->nama ?? 'Umum' }}
                </span>
                <span class="book-price-tag">
                    {{ $book->formatted_harga }}
                </span>
            </div>

            <h3 class="fw-bold text-slate-900 line-clamp-2 mb-1"
                style="min-height: 2.5rem; font-size: 0.98rem; line-height: 1.35; cursor: pointer;"
                data-bs-toggle="modal" data-bs-target="#bookDetailModal-{{ $book->id }}"
                title="{{ $book->judul }}">
                {{ $book->judul }}
            </h3>

            <div class="text-slate-600 fw-medium text-truncate mb-3" style="font-size: 0.81rem;">
                Oleh {{ $book->penulis }}
            </div>

            {{-- Footer Kartu Arsip --}}
            <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-1" style="font-size: 0.74rem; border-top-style: dashed !important;">
                <div class="d-flex align-items-center gap-1 text-nowrap">
                    <span class="text-slate-600">Sisa: <strong class="{{ $book->stok > 0 ? 'text-slate-900' : 'text-danger' }}">{{ $book->stok }}</strong></span>
                    <span class="text-slate-300">&bull;</span>
                    <span class="fw-medium text-slate-600">{{ $soldCount }} terjual</span>
                </div>

                <button type="button" class="btn btn-soft-secondary btn-sm py-1 px-2 flex-shrink-0"
                    data-bs-toggle="modal" data-bs-target="#bookDetailModal-{{ $book->id }}"
                    style="font-size: 0.72rem; min-height: 28px;">
                    Sinopsis
                </button>
            </div>

            {{-- Komponen Tombol Aksi Terpisah Sesuai Role --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    @include('admin.books.partials.card-actions', ['book' => $book])
                @else
                    @include('user.books.partials.card-actions', ['book' => $book])
                @endif
            @endauth
        </div>
    </div>
</div>

@include('books.partials.detail-modal', [
    'book' => $book,
    'gradientClass' => $gradientClass,
    'soldCount' => $soldCount,
])
