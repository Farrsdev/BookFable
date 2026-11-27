@extends('layouts.app')

@section('title', 'Dashboard Admin : BookFable')

@section('content')
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    {{-- Unified Bookseller Accounting Ledger Strip (Replaces Chelf's Banner + 4 Separate Stat Cards) --}}
    <div class="admin-ledger-strip mb-4">
        {{-- Top Command Bar with Integrated Month/Year Filter --}}
        <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3" style="background: var(--paper-warm);">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="drawer-brass-plate">BUKU BESAR OPERASIONAL</span>
                    <span class="small font-monospace text-slate-600">
                        &bull; {{ $month ? ($namaBulan[$month] ?? $month) : 'Semua Bulan' }} {{ $year ?: 'Semua Tahun' }}
                    </span>
                </div>
                <h1 class="h3 fw-extrabold text-slate-900 mb-0">
                    Meja Kerja &amp; <span class="text-gradient-brand">Pembukuan Pustaka</span>
                </h1>
            </div>

            <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap align-items-center gap-2">
                <select name="month" class="form-select form-select-sm" style="width: auto; min-width: 145px;" aria-label="Filter bulan">
                    <option value="">-- Semua Bulan --</option>
                    @foreach($namaBulan as $num => $label)
                        <option value="{{ $num }}" @selected((int) ($month ?? 0) === $num)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="year" class="form-select form-select-sm" style="width: auto; min-width: 130px;" aria-label="Filter tahun">
                    <option value="">-- Semua Tahun --</option>
                    @foreach(range((int) date('Y'), 2023) as $yr)
                        <option value="{{ $yr }}" @selected((int) ($year ?? 0) === $yr)>{{ $yr }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm px-3">Filter Periode</button>
                @if(!empty($month) || !empty($year))
                    <a href="{{ route('dashboard') }}" class="btn btn-soft-danger btn-sm" aria-label="Reset filter periode">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- 4-Column Divided Accounting Ledger Row (Minimalist Warm Brown Monochrome) --}}
        <div class="row g-0">
            <div class="col-sm-6 col-lg-3 admin-ledger-cell">
                <div class="small text-slate-600 fw-semibold mb-1">Omzet Penjualan</div>
                <div class="fs-4 fw-bold text-slate-900 my-1">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
                <div class="small text-slate-600">
                    Terjual: <strong class="text-slate-900">{{ $stats['buku_terjual'] }}</strong> buku
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 admin-ledger-cell">
                <div class="small text-slate-600 fw-semibold mb-1">Status Transaksi</div>
                <div class="fs-4 fw-bold text-slate-900 my-1">{{ $stats['transaksi_selesai'] }} Selesai</div>
                <div class="small text-slate-600">
                    Menunggu Konfirmasi: <strong class="text-primary">{{ $stats['menunggu_konfirmasi'] }}</strong>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 admin-ledger-cell">
                <div class="small text-slate-600 fw-semibold mb-1">Koleksi Katalog</div>
                <div class="fs-4 fw-bold text-slate-900 my-1">{{ $stats['total_judul'] }} Judul</div>
                <div class="small text-slate-600">
                    Total Stok Tersedia: <strong class="text-slate-900">{{ $stats['stok_tersedia'] }}</strong> buku
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 admin-ledger-cell">
                <div class="small text-slate-600 fw-semibold mb-1">Aktivitas Pelanggan</div>
                <div class="fs-4 fw-bold text-slate-900 my-1">{{ $stats['keranjang_aktif'] }} Item Cart</div>
                <div class="small text-slate-600">
                    Pelanggan Terdaftar: <a href="{{ route('users.index') }}" class="fw-bold text-primary text-decoration-none">{{ $stats['total_pelanggan'] }} akun</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Asymmetric Split: Left = Cashier Order Feed (5 cols), Right = Shelf Restock Desk (7 cols) --}}
    <div class="row g-4">
        {{-- LEFT COLUMN: Nota Transaksi Terbaru (Log Kasir) --}}
        <div class="col-lg-5">
            <div class="card h-100 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small font-monospace fw-bold text-primary d-block">LOG KASIR</span>
                        <h2 class="h6 fw-bold text-slate-900 mb-0">Nota Pesanan Terbaru</h2>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="btn btn-soft-primary btn-sm">Buka Kasir</a>
                </div>

                <div class="card-body p-3 flex-grow-1">
                    <div class="d-flex flex-column gap-2">
                        @forelse($recentTransactions as $trx)
                            <div class="p-3 rounded-3 border" style="background: var(--paper-bg);">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div>
                                        <span class="fw-bold text-slate-900">{{ $trx->user->name ?? '-' }}</span>
                                        <span class="text-slate-500">&bull;</span>
                                        <code class="text-primary fw-bold">{{ $trx->kode_transaksi }}</code>
                                    </div>
                                    <span class="badge bg-secondary bg-opacity-10 text-slate-700 border">
                                        {{ strtoupper($trx->status) }}
                                    </span>
                                </div>
                                <div class="small text-slate-700 mb-2">
                                    {{ $trx->items->map(fn($it) => ($it->book->judul ?? 'Buku') . ' (' . $it->jumlah . 'x)')->implode(', ') }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                                    <span class="text-slate-600">{{ $trx->total_item }} buku &bull; <span class="font-monospace">{{ $trx->metode_pembayaran }}</span></span>
                                    <strong class="text-slate-900">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-slate-600 py-5">
                                <i class="bi bi-receipt fs-2 d-block mb-1 opacity-50" aria-hidden="true"></i>
                                Belum ada transaksi penjualan.
                            </div>
                        @endforelse
                    </div>
                </div>

                @if($recentTransactions->hasPages())
                    <div class="card-footer py-3 px-4 mt-auto">
                        {{ $recentTransactions->links('pagination.bookstore') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- RIGHT COLUMN: Rak Buku yang Perlu Diisi Ulang (Stok <= 5) --}}
        <div class="col-lg-7">
            <div class="card h-100 overflow-hidden">
                <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <span class="small font-monospace fw-bold text-danger d-block">PERINGATAN INVENTARIS RAK</span>
                        <h2 class="h6 fw-bold text-slate-900 mb-0">
                            Buku dengan Stok Menipis (&le; 5 Buku)
                        </h2>
                    </div>
                    <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah Judul Baru
                    </a>
                </div>

                <div class="table-responsive flex-grow-1">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Edisi Buku &amp; Pengarang</th>
                                <th>Laci Kategori</th>
                                <th>Harga</th>
                                <th>Sisa di Rak</th>
                                <th class="pe-4 text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockBooks as $book)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-slate-900">{{ $book->judul }}</div>
                                        <div class="small text-slate-600">{{ $book->penulis }}</div>
                                    </td>
                                    <td>
                                        <span class="rack-badge">
                                            {{ $book->category->nama ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="book-price-tag" style="font-size: 0.78rem;">{{ $book->formatted_harga }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-slate-700 border">
                                            {{ $book->stok }} buku
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-soft-primary btn-sm">
                                            <i class="bi bi-box-arrow-in-down" aria-hidden="true"></i> Isi Stok
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-slate-600 py-5">
                                        <i class="bi bi-check2-circle text-success fs-3 d-block mb-1" aria-hidden="true"></i>
                                        Seluruh stok buku masih aman (&gt; 5 buku).
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($lowStockBooks->hasPages())
                    <div class="card-footer py-3 px-4 mt-auto">
                        {{ $lowStockBooks->links('pagination.bookstore') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
