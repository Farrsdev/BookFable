@extends('layouts.app')

@section('title', 'Katalog Buku : BookFable')

@section('content')
    {{-- Storefront Wooden Signboard Header --}}
    <div class="bookshop-signboard p-4 mb-4">
        <div class="row align-items-center justify-content-between g-3 mb-3 pb-3 border-bottom" style="border-bottom-style: dashed !important;">
            <div class="col-lg-7">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="drawer-brass-plate">ARSIP PUSTAKA &amp; TOKO BUKU</span>
                    <span class="small text-slate-600 font-monospace">
                        &bull; <strong id="book-result-total" class="text-slate-900">{{ $books->total() }}</strong> Judul di Rak
                    </span>
                </div>
                <h1 class="fw-extrabold text-slate-900 mb-1" style="font-size: clamp(1.5rem, 2.5vw, 2.1rem);">
                    Lorong Rak &amp; <span class="text-gradient-brand">Katalog Bacaan</span>
                </h1>
                <p class="text-slate-600 mb-0" style="font-size: 0.92rem;">
                    Pilih plang lorong kategori di bawah atau ketik judul, pengarang, dan nomor ISBN untuk mencari buku di rak.
                </p>
            </div>

            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <button type="button" class="btn btn-soft-primary"
                            data-bs-toggle="modal" data-bs-target="#categoryModal">
                            <i class="bi bi-tags-fill" aria-hidden="true"></i> + Laci Kategori
                        </button>
                        <a href="{{ route('books.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Buku ke Rak
                        </a>
                    @else
                        @php
                            $cartCount = (int) auth()->user()->carts()->sum('jumlah');
                        @endphp
                        <a href="{{ route('cart.index') }}" class="btn btn-primary">
                            <i class="bi bi-basket2-fill" aria-hidden="true"></i> Keranjang (<span data-cart-count-text>{{ $cartCount }}</span>)
                        </a>
                        <a href="{{ route('transactions.index') }}" class="btn btn-soft-secondary">
                            <i class="bi bi-receipt" aria-hidden="true"></i> Pesanan Saya
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Masuk untuk Membeli
                    </a>
                @endauth
            </div>
        </div>

        {{-- Search & Sort Desk Integrated in Signboard --}}
        <form id="book-search-form" method="GET" action="{{ route('books.index') }}">
            @if(request()->filled('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            @endif
            @if(request()->filled('availability'))
                <input type="hidden" name="availability" value="{{ request('availability') }}">
            @endif

            <div class="row g-2 align-items-center">
                <div class="col-md-6 col-xl-7">
                    <div class="opac-search-bar d-flex align-items-center ps-3">
                        <i class="bi bi-search text-primary me-2" aria-hidden="true"></i>
                        <input id="book-search-input" type="text" name="search" class="form-control ps-1"
                            placeholder="Cari judul buku, penulis, atau ISBN..."
                            value="{{ request('search') }}" autocomplete="off" aria-label="Cari buku">
                    </div>
                </div>

                <div class="col-sm-6 col-md-3 col-xl-3">
                    <select name="sort" class="form-select" aria-label="Urutkan katalog buku" onchange="this.form.submit()">
                        <option value="terbaru" {{ request('sort') === 'terbaru' ? 'selected' : '' }}>Urut: Terbaru di Rak</option>
                        <option value="termurah" {{ request('sort') === 'termurah' ? 'selected' : '' }}>Urut: Harga Termurah</option>
                        <option value="termahal" {{ request('sort') === 'termahal' ? 'selected' : '' }}>Urut: Harga Termahal</option>
                        <option value="az" {{ request('sort') === 'az' ? 'selected' : '' }}>Urut: Judul A-Z</option>
                    </select>
                </div>

                <div class="col-sm-6 col-md-3 col-xl-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari Buku
                    </button>
                    @if(request()->hasAny(['search', 'category_id', 'availability']))
                        <a href="{{ route('books.index') }}" class="btn btn-soft-danger px-3" title="Reset Semua Filter" aria-label="Reset semua filter">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
        <p id="book-search-status" class="visually-hidden" aria-live="polite"></p>
        <div id="book-search-error" class="alert alert-danger d-none mt-2 mb-0" role="alert"></div>
    </div>

    {{-- Full-Width Horizontal Wooden Shelf Tab Bar (Categories & Availability) --}}
    <div class="catalog-drawer mb-4 p-3" aria-label="Plang Lorong Kategori">
        <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="drawer-brass-plate me-1">
                    <i class="bi bi-signpost-split-fill me-1" aria-hidden="true"></i> LORONG RAK
                </span>

                <a href="{{ route('books.index', array_filter(['search' => request('search'), 'availability' => request('availability')])) }}"
                    class="filter-chip aisle-link {{ !request()->filled('category_id') ? 'active' : '' }}">
                    <span>Semua Rak</span>
                    <span class="aisle-count ms-1">{{ $categories->sum('books_count') }}</span>
                </a>

                @foreach($categories as $cat)
                    <a href="{{ route('books.index', array_filter(['search' => request('search'), 'category_id' => $cat->id, 'availability' => request('availability')])) }}"
                        class="filter-chip aisle-link {{ (string) request('category_id') === (string) $cat->id ? 'active' : '' }}">
                        <span>{{ $cat->nama }}</span>
                        <span class="aisle-count ms-1">{{ $cat->books_count }}</span>
                    </a>
                @endforeach

                @auth
                    @if(auth()->user()->role === 'admin')
                        <button type="button" class="btn btn-soft-primary btn-sm"
                            data-bs-toggle="modal" data-bs-target="#categoryModal">
                            <i class="bi bi-plus-circle-fill" aria-hidden="true"></i> Kelola Rak
                        </button>
                    @endif
                @endauth
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 pt-2 pt-xl-0 border-top border-xl-0">
                <span class="small fw-bold text-slate-600 me-1">Stok:</span>
                <a href="{{ route('books.index', array_filter(['search' => request('search'), 'category_id' => request('category_id')])) }}"
                    class="filter-chip aisle-link {{ !request()->filled('availability') ? 'active' : '' }}">
                    <span>Semua</span>
                </a>
                <a href="{{ route('books.index', array_filter(['search' => request('search'), 'category_id' => request('category_id'), 'availability' => 'available'])) }}"
                    class="filter-chip aisle-link {{ request('availability') === 'available' ? 'active' : '' }}">
                    <span><span class="status-dot bg-success me-1"></span> Tersedia</span>
                </a>
                <a href="{{ route('books.index', array_filter(['search' => request('search'), 'category_id' => request('category_id'), 'availability' => 'out_of_stock'])) }}"
                    class="filter-chip aisle-link {{ request('availability') === 'out_of_stock' ? 'active' : '' }}">
                    <span><span class="status-dot bg-danger me-1"></span> Habis</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Full-Width Wooden Bookshelf Display (4 Books per Row) --}}
    <div id="book-search-results" aria-busy="false" aria-live="polite">
        @include('books.partials.results', ['books' => $books])
    </div>

    {{-- Modal Kategori khusus Admin --}}
    @auth
        @if(auth()->user()->role === 'admin')
            @include('admin.books.partials.category-modal')
        @endif
    @endauth

    <script>
        const bookSearchForm = document.getElementById('book-search-form');
        const bookSearchInput = document.getElementById('book-search-input');
        const bookSearchResults = document.getElementById('book-search-results');
        const bookSearchTotal = document.getElementById('book-result-total');
        const bookSearchStatus = document.getElementById('book-search-status');
        const bookSearchError = document.getElementById('book-search-error');
        let bookSearchTimer = null;
        let bookSearchController = null;

        const syncFilterChipsWithSearch = (searchValue) => {
            document.querySelectorAll('a.filter-chip[href]').forEach((chip) => {
                const url = new URL(chip.href, window.location.origin);
                if (searchValue) {
                    url.searchParams.set('search', searchValue);
                } else {
                    url.searchParams.delete('search');
                }
                url.searchParams.delete('page');
                chip.href = url.toString();
            });
        };

        const fetchCatalogResults = async (targetUrl, { pushHistory = false, scrollToResults = false } = {}) => {
            if (bookSearchController) {
                bookSearchController.abort();
            }

            const controller = new AbortController();
            bookSearchController = controller;
            bookSearchResults.setAttribute('aria-busy', 'true');
            bookSearchStatus.textContent = 'Memuat hasil pencarian.';
            bookSearchError.classList.add('d-none');

            try {
                const response = await fetch(targetUrl, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error('Pencarian buku gagal dimuat.');
                }

                const result = await response.json();

                if (bookSearchController !== controller) {
                    return;
                }

                bookSearchResults.innerHTML = result.html;
                bookSearchTotal.textContent = new Intl.NumberFormat('id-ID').format(result.total);
                bookSearchStatus.textContent = result.total === 0
                    ? 'Tidak ada buku yang cocok.'
                    : `Ditemukan ${result.total} buku.`;

                const nextRelativeUrl = targetUrl.pathname + targetUrl.search;
                if (pushHistory) {
                    window.history.pushState(null, '', nextRelativeUrl);
                } else {
                    window.history.replaceState(null, '', nextRelativeUrl);
                }

                if (scrollToResults) {
                    bookSearchResults.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                bookSearchError.textContent = 'Pencarian gagal dimuat. Silakan coba lagi.';
                bookSearchError.classList.remove('d-none');
                bookSearchStatus.textContent = 'Pencarian gagal dimuat.';
            } finally {
                if (bookSearchController === controller) {
                    bookSearchController = null;
                    bookSearchResults.setAttribute('aria-busy', 'false');
                }
            }
        };

        const searchBooks = () => {
            const searchUrl = new URL(bookSearchForm.action, window.location.origin);
            const query = new URLSearchParams(new FormData(bookSearchForm));
            const trimmedSearch = bookSearchInput.value.trim();

            if (trimmedSearch) {
                query.set('search', trimmedSearch);
            } else {
                query.delete('search');
            }

            query.delete('page');
            searchUrl.search = query.toString();
            syncFilterChipsWithSearch(trimmedSearch);

            return fetchCatalogResults(searchUrl, { pushHistory: false, scrollToResults: false });
        };

        bookSearchForm.addEventListener('submit', (event) => {
            event.preventDefault();
            window.clearTimeout(bookSearchTimer);
            searchBooks();
        });

        bookSearchInput.addEventListener('input', () => {
            window.clearTimeout(bookSearchTimer);

            if (bookSearchController) {
                bookSearchController.abort();
            }

            bookSearchTimer = window.setTimeout(searchBooks, 300);
        });

        bookSearchResults.addEventListener('click', (event) => {
            const pageLink = event.target.closest('.pagination a.page-link');
            if (!pageLink || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            event.preventDefault();
            const targetUrl = new URL(pageLink.href, window.location.origin);
            fetchCatalogResults(targetUrl, { pushHistory: true, scrollToResults: true });
        });

        window.addEventListener('popstate', () => {
            const currentUrl = new URL(window.location.href);
            bookSearchInput.value = currentUrl.searchParams.get('search') || '';
            syncFilterChipsWithSearch(bookSearchInput.value.trim());
            fetchCatalogResults(currentUrl, { pushHistory: false, scrollToResults: false });
        });
    </script>
@endsection
