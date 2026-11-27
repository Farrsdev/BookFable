@extends('layouts.app')

@section('title', 'Manajemen Transaksi Penjualan : BookFable')

@section('content')
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    {{-- Cashier Register Header & Integrated Filter Desk --}}
    <div class="bookshop-signboard p-4 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 pb-3 mb-3 border-bottom" style="border-bottom-style: dashed !important;">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="drawer-brass-plate">MEJA KASIR &amp; PEMBUKUAN NOTA</span>
                    <span class="small font-monospace text-slate-600">
                        &bull; Pemasukan Lunas: <strong class="text-success">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</strong>
                    </span>
                </div>
                <h1 class="h3 fw-extrabold text-slate-900 mb-0">
                    Verifikasi Pesanan &amp; <span class="text-gradient-brand">Kasir Toko</span>
                </h1>
            </div>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adminTransactionModal">
                <i class="bi bi-cash-register" aria-hidden="true"></i> + Input Penjualan Kasir
            </button>
        </div>

        <form method="GET" action="{{ route('transactions.index') }}">
            <div class="row g-2 align-items-center">
                <div class="col-lg-4">
                    <div class="opac-search-bar d-flex align-items-center ps-3">
                        <i class="bi bi-search text-primary me-2" aria-hidden="true"></i>
                        <input type="text" name="search" class="form-control ps-1"
                            placeholder="Cari kode nota, pembeli, metode, atau judul..."
                            value="{{ request('search') }}" aria-label="Cari transaksi">
                    </div>
                </div>
                <div class="col-sm-4 col-lg-2">
                    <select name="month" class="form-select" aria-label="Pilih bulan">
                        <option value="">Semua Bulan</option>
                        @foreach($namaBulan as $num => $label)
                            <option value="{{ $num }}" @selected((int) request('month') === $num)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 col-lg-2">
                    <select name="year" class="form-select" aria-label="Pilih tahun">
                        <option value="">Semua Tahun</option>
                        @foreach(range((int) date('Y'), 2023) as $yr)
                            <option value="{{ $yr }}" @selected((int) request('year') === $yr)>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-4 col-lg-2">
                    <select name="history_status" class="form-select" aria-label="Filter status riwayat">
                        <option value="">Semua Status Arsip</option>
                        <option value="selesai" @selected(request('history_status') === 'selesai')>Selesai / Lunas</option>
                        <option value="dibatalkan" @selected(request('history_status') === 'dibatalkan')>Dibatalkan</option>
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Saring</button>
                    @if(request()->hasAny(['search', 'history_status', 'month', 'year']))
                        <a href="{{ route('transactions.index') }}" class="btn btn-soft-danger" title="Reset" aria-label="Reset filter transaksi">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- BAGIAN 1: ANTREAN VERIFIKASI KASIR (KARTU NOTA MASUK) --}}
    <div class="catalog-drawer mb-5">
        <div class="catalog-drawer-header py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-inbox-fill text-primary fs-5" aria-hidden="true"></i>
                <div>
                    <h2 class="h6 fw-extrabold text-slate-900 mb-0">I &bull; Antrean Pesanan Masuk (Menunggu Verifikasi)</h2>
                    <span class="small text-slate-600">Verifikasi pembayaran pelanggan sebelum buku dikemas dan dikirim</span>
                </div>
            </div>
            <span class="drawer-brass-plate">
                {{ $pendingTransactions->total() }} ANTREAN
            </span>
        </div>

        <div class="p-3 p-lg-4">
            @forelse($pendingTransactions as $trx)
                <div class="p-3 mb-3 rounded-3 border" style="background: var(--paper-bg);">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-3">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="rack-badge font-monospace text-primary fw-bold">{{ $trx->kode_transaksi }}</span>
                                <span class="badge bg-secondary bg-opacity-10 text-slate-700 border">MENUNGGU</span>
                            </div>
                            <div class="fw-bold text-slate-900">{{ $trx->user->name ?? '-' }}</div>
                            <div class="small text-slate-600 font-monospace" style="font-size: 0.74rem;">
                                {{ $trx->user->nomor_anggota ?? '-' }} &bull; {{ $trx->tanggal_transaksi?->format('d-m-Y') }}
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="small fw-bold text-slate-600 mb-1">Rincian Buku ({{ $trx->total_item }} buku):</div>
                            @foreach($trx->items as $item)
                                <div class="small mb-1">
                                    <strong class="text-slate-900">{{ $item->book->judul ?? 'Buku' }}</strong>
                                    <span class="text-slate-600 font-monospace">({{ $item->jumlah }}x @ Rp {{ number_format($item->harga_satuan, 0, ',', '.') }})</span>
                                </div>
                            @endforeach
                            @if($trx->alamat_pengiriman)
                                <div class="small text-slate-600 mt-1" style="font-size: 0.75rem;">
                                    <i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i> {{ $trx->alamat_pengiriman }}
                                </div>
                            @endif
                        </div>

                        <div class="col-md-2">
                            <div class="small text-slate-600">Tagihan &amp; Metode</div>
                            <div class="my-1">
                                <span class="book-price-tag">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                            </div>
                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 font-monospace">
                                {{ $trx->metode_pembayaran }}
                            </span>
                        </div>

                        <div class="col-md-3 text-md-end">
                            <div class="d-flex flex-wrap justify-content-md-end gap-1">
                                <form action="{{ route('transactions.approve', $trx) }}" method="POST"
                                    onsubmit="return confirm('Konfirmasi pembayaran transaksi {{ $trx->kode_transaksi }} ({{ $trx->metode_pembayaran }}) sebagai SELESAI / LUNAS?')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm" title="Selesaikan Transaksi">
                                        <i class="bi bi-check2-circle" aria-hidden="true"></i> Selesaikan
                                    </button>
                                </form>

                                <form action="{{ route('transactions.cancel', $trx) }}" method="POST"
                                    onsubmit="return confirm('Batalkan transaksi ini dan kembalikan stok buku?')">
                                    @csrf
                                    <button type="submit" class="btn btn-soft-danger btn-sm" title="Batalkan Pesanan">
                                        <i class="bi bi-x-circle" aria-hidden="true"></i> Batal
                                    </button>
                                </form>

                                <a href="{{ route('chat.index', ['transaction_id' => $trx->id, 'user_id' => $trx->user_id]) }}" class="btn btn-soft-primary btn-sm" title="Chat Pelanggan">
                                    <i class="bi bi-chat-dots" aria-hidden="true"></i> Chat
                                </a>

                                <a href="{{ route('transactions.receipt', $trx) }}" class="btn btn-soft-secondary btn-sm" title="Lihat Struk">
                                    <i class="bi bi-receipt" aria-hidden="true"></i> Struk
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-slate-600">
                    <i class="bi bi-check2-all fs-3 text-success d-block mb-1" aria-hidden="true"></i>
                    Tidak ada pesanan yang menunggu konfirmasi saat ini.
                </div>
            @endforelse
        </div>
    </div>

    @if($pendingTransactions->hasPages())
        <div class="mt-3 mb-5">
            {{ $pendingTransactions->links('pagination::bootstrap-5') }}
        </div>
    @endif

    {{-- BAGIAN 2: BUKU BESAR ARSIP TRANSAKSI (SELESAI / DIBATALKAN) --}}
    <div class="card overflow-hidden">
        <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h2 class="h6 fw-extrabold text-slate-900 mb-0">II &bull; Buku Besar Arsip Penjualan (Selesai &amp; Dibatalkan)</h2>
                <span class="small text-slate-600">
                    Catatan historis transaksi toko
                    @if($month || $year)
                        ({{ $month ? ($namaBulan[$month] ?? $month) : 'Semua Bulan' }} {{ $year ?: '' }})
                    @endif
                </span>
            </div>
            <span class="rack-badge font-monospace">
                {{ $historyTransactions->total() }} ARSIP NOTA
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Nomor Nota &amp; Tanggal</th>
                        <th>Identitas Pembeli</th>
                        <th>Daftar Buku</th>
                        <th>Nominal &amp; Pembayaran</th>
                        <th>Stempel Status</th>
                        <th class="pe-4 text-end">Tindakan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($historyTransactions as $trx)
                        <tr>
                            <td class="ps-4" style="width: 175px;">
                                <span class="rack-badge font-monospace text-slate-700">{{ $trx->kode_transaksi }}</span>
                                <div class="small text-slate-600 mt-1">
                                    {{ $trx->tanggal_transaksi?->format('d-m-Y') }}
                                </div>
                            </td>

                            <td style="min-width: 180px;">
                                <div class="fw-bold text-slate-900">{{ $trx->user->name ?? '-' }}</div>
                                <div class="small text-slate-600 font-monospace" style="font-size: 0.75rem;">
                                    {{ $trx->user->nomor_anggota ?? '-' }}
                                </div>
                            </td>

                            <td>
                                @foreach($trx->items as $item)
                                    <div class="small mb-1">
                                        <strong class="text-slate-900">{{ $item->book->judul ?? 'Buku' }}</strong>
                                        <span class="text-slate-600">({{ $item->jumlah }}x @ Rp {{ number_format($item->harga_satuan, 0, ',', '.') }})</span>
                                    </div>
                                @endforeach
                                @if($trx->alamat_pengiriman)
                                    <div class="small text-slate-600 mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-geo-alt-fill text-muted me-1" aria-hidden="true"></i> {{ $trx->alamat_pengiriman }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="fw-extrabold {{ $trx->status === 'selesai' ? 'text-success' : 'text-slate-500' }}">
                                    Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                                </div>
                                <div class="mt-1">
                                    <span class="badge bg-secondary bg-opacity-10 text-slate-700 font-monospace">
                                        {{ $trx->metode_pembayaran }}
                                    </span>
                                    <span class="small text-slate-600 ms-1">({{ $trx->total_item }} buku)</span>
                                </div>
                            </td>

                            <td>
                                @php
                                    $badgeClass = match($trx->status) {
                                        'selesai' => 'bg-success bg-opacity-10 text-success border border-success border-opacity-25',
                                        'dibatalkan' => 'bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25',
                                        default => 'bg-warning bg-opacity-10 text-dark border border-warning border-opacity-50',
                                    };
                                    $iconClass = match($trx->status) {
                                        'selesai' => 'bi-check-circle-fill',
                                        'dibatalkan' => 'bi-x-circle-fill',
                                        default => 'bi-clock',
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }} px-2 py-1">
                                    <i class="bi {{ $iconClass }} me-1" aria-hidden="true"></i>{{ strtoupper($trx->status) }}
                                </span>
                            </td>

                            <td class="pe-4 text-end" style="white-space: nowrap;">
                                <div class="d-flex flex-wrap justify-content-end gap-1">
                                    <a href="{{ route('chat.index', ['transaction_id' => $trx->id, 'user_id' => $trx->user_id]) }}" class="btn btn-soft-primary btn-sm" title="Chat Pelanggan">
                                        <i class="bi bi-chat-dots" aria-hidden="true"></i> Chat
                                    </a>
                                    <a href="{{ route('transactions.receipt', $trx) }}" class="btn btn-soft-secondary btn-sm" title="Lihat Struk">
                                        <i class="bi bi-receipt" aria-hidden="true"></i> Struk
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-slate-600">
                                <i class="bi bi-inbox fs-2 d-block mb-2" aria-hidden="true"></i>
                                Belum ada riwayat transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($historyTransactions->hasPages())
        <div class="mt-4">
            {{ $historyTransactions->links('pagination::bootstrap-5') }}
        </div>
    @endif

    @include('admin.transactions.partials.create-modal')
@endsection
