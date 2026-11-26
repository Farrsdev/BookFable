{{-- Modal Pop-Up Detail Buku (Sinopsis, Harga, Stok & Form Tambah ke Keranjang) --}}
<div class="modal fade" id="bookDetailModal-{{ $book->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-3 overflow-hidden" style="background: var(--paper-card);">
            <div class="modal-header border-bottom px-4 py-3" style="background: var(--paper-warm);">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 mb-1">
                        {{ $book->category ? ($book->category->kode_ddc ? "[{$book->category->kode_ddc}] " : '') . $book->category->nama : 'Kategori Umum' }}
                    </span>
                    <h5 class="modal-title fw-bold font-serif text-slate-900 mb-0">{{ $book->judul }}</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup detail buku"></button>
            </div>

            <div class="modal-body p-4" style="background: var(--paper-card);">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="book-cover-wrapper shadow-sm">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" class="book-cover-img" width="300" height="400" alt="Cover {{ $book->judul }}">
                            @else
                                <div class="cover-placeholder {{ $gradientClass }}">
                                    <i class="bi bi-journal-bookmark fs-3 opacity-75" aria-hidden="true"></i>
                                    <div class="fw-bold font-serif my-auto">{{ $book->judul }}</div>
                                    <div class="small opacity-75">{{ $book->penulis }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="mt-3 p-3 rounded-3 text-center" style="background: var(--brand-soft); border: 1px solid var(--brand-border);">
                            <div class="small text-slate-600">Harga Edisi Cetak</div>
                            <div class="fs-4 fw-bold font-serif text-primary">{{ $book->formatted_harga }}</div>
                        </div>
                    </div>

                    <div class="col-md-8 d-flex flex-column">
                        <div class="row g-3 small mb-3 p-3 rounded-3" style="background: var(--paper-warm); border: 1px solid var(--shelf-border);">
                            <div class="col-sm-6">
                                <div class="text-slate-600 mb-1">Penulis / Pengarang</div>
                                <div class="fw-bold text-slate-900">{{ $book->penulis }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-slate-600 mb-1">Penerbit &amp; Tahun</div>
                                <div class="fw-semibold text-slate-900">{{ $book->penerbit ?? '-' }} ({{ $book->tahun_terbit ?? '-' }})</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-slate-600 mb-1">Nomor ISBN</div>
                                <div class="fw-semibold font-monospace text-slate-900">{{ $book->isbn ?? 'Belum tercatat' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-slate-600 mb-1">Kode Rak Toko</div>
                                <div><span class="rack-badge"><i class="bi bi-geo-alt-fill text-primary"></i> {{ $book->call_number ?? 'Rak Umum' }}</span></div>
                            </div>
                        </div>

                        <h6 class="fw-bold text-slate-900 mb-1">Sinopsis &amp; Deskripsi Buku</h6>
                        <p class="text-slate-700 small lh-lg mb-3">
                            {{ $book->sinopsis ?: 'Buku original berkualitas dengan jaminan ketersediaan stok resmi dari BookStore.' }}
                        </p>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <span class="small fw-semibold text-slate-700">Status Stok:</span>
                                <div class="d-flex gap-2">
                                    @if($book->stok > 0)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2">
                                            Tersedia: {{ $book->stok }} Buku
                                        </span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-3 py-2">
                                            Stok Habis
                                        </span>
                                    @endif
                                    <span class="badge bg-secondary bg-opacity-10 text-slate-700 border px-3 py-2">
                                        Terjual: {{ $soldCount ?? 0 }} Buku
                                    </span>
                                </div>
                            </div>

                            @auth
                                @if(auth()->user()->role === 'user')
                                    @if($book->stok > 0)
                                        <form action="{{ route('cart.store', $book) }}" method="POST"
                                            class="p-3 rounded-3 js-cart-add-form" data-book-id="{{ $book->id }}" style="background: var(--paper-warm); border: 1px solid var(--shelf-border);">
                                            @csrf
                                            <label class="form-label small fw-bold text-slate-900 mb-2" for="modal-qty-{{ $book->id }}">
                                                <i class="bi bi-basket2-fill text-primary me-1" aria-hidden="true"></i>
                                                Pilih Jumlah Pembelian (Maksimal {{ $book->stok }} buku)
                                            </label>
                                            <div class="d-flex flex-wrap gap-2">
                                                <input id="modal-qty-{{ $book->id }}" type="number" name="jumlah" class="form-control" style="max-width: 110px;"
                                                    min="1" max="{{ $book->stok }}" value="1" required>
                                                <button type="submit" name="redirect_cart" value="0" class="btn btn-soft-primary px-3 text-nowrap">
                                                    <i class="bi bi-cart-plus" aria-hidden="true"></i> + Keranjang
                                                </button>
                                                <button type="submit" name="redirect_cart" value="1" class="btn btn-primary px-4 text-nowrap flex-grow-1">
                                                    <i class="bi bi-bag-check-fill" aria-hidden="true"></i> Beli Sekarang
                                                </button>
                                            </div>
                                        </form>
                                    @else
                                        <div class="alert alert-secondary mb-0 small text-center">
                                            Maaf, stok buku ini sedang habis dan belum dapat dibeli.
                                        </div>
                                    @endif
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 py-2">
                                    <i class="bi bi-box-arrow-in-right"></i> Masuk Akun untuk Membeli Buku Ini
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
