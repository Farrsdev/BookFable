@extends('layouts.app')

@section('title', 'Laporan Penjualan & Inventaris Stok : BookFable')

@section('content')
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    {{-- Official Bookshop Audit Ledger Header & Unified Summary Strip --}}
    <div class="admin-ledger-strip mb-4">
        <div class="p-3 p-lg-4 border-bottom d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3" style="background: var(--paper-warm);">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="drawer-brass-plate">LEMBAR AUDIT RESMI BOOKFABLE</span>
                    <span class="small font-monospace text-slate-600">
                        &bull; Periode: <strong>{{ $namaBulan[$month] ?? $month }} {{ $year }}</strong>
                    </span>
                </div>
                <h1 class="h3 fw-extrabold text-slate-900 mb-0">
                    Laporan Penjualan &amp; <span class="text-gradient-brand">Audit Inventaris Rak</span>
                </h1>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 no-print">
                <form method="GET" action="{{ route('reports.index') }}" class="d-flex flex-wrap align-items-center gap-2 me-xl-2">
                    <select name="month" class="form-select form-select-sm" style="width: auto; min-width: 135px;" aria-label="Bulan laporan">
                        @foreach($namaBulan as $num => $label)
                            <option value="{{ $num }}" @selected($month === $num)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="number" name="year" class="form-control form-control-sm font-monospace" style="width: 95px;" value="{{ $year }}" min="2020" max="2035" aria-label="Tahun laporan">
                    <button type="submit" class="btn btn-primary btn-sm px-3">Tampilkan</button>
                </form>

                <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">
                    <i class="bi bi-printer-fill" aria-hidden="true"></i> Cetak PDF
                </button>
                <a href="{{ route('reports.export-csv', ['month' => $month, 'year' => $year]) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i> Export CSV
                </a>
            </div>
        </div>

        {{-- Unified 4-Section Divided Accounting Strip (Minimalist Warm Brown Monochrome) --}}
        <div class="row g-0 align-items-stretch">
            <div class="col-6 col-lg-3 admin-ledger-cell d-flex flex-column justify-content-between">
                <div class="small text-slate-600 fw-semibold">Total Transaksi ({{ $namaBulan[$month] ?? $month }})</div>
                <div class="fs-3 fw-bold text-slate-900 my-1">{{ $summary['total_transaksi_bulan_ini'] }}</div>
                <div class="small text-secondary">Lunas/Selesai: <strong>{{ $summary['transaksi_selesai_bulan_ini'] }}</strong> nota</div>
            </div>
            <div class="col-6 col-lg-3 admin-ledger-cell d-flex flex-column justify-content-between">
                <div class="small text-slate-600 fw-semibold">Total Buku Terjual</div>
                <div class="fs-3 fw-bold text-slate-900 my-1">{{ $summary['buku_terjual_bulan_ini'] }} Buku</div>
                <div class="small text-secondary">Stok terpotong otomatis saat checkout</div>
            </div>
            <div class="col-6 col-lg-3 admin-ledger-cell d-flex flex-column justify-content-between">
                <div class="small text-slate-600 fw-semibold">Pendapatan Bulan Ini</div>
                <div class="fs-3 fw-bold text-primary my-1">Rp {{ number_format($summary['pendapatan_bulan_ini'], 0, ',', '.') }}</div>
                <div class="small text-secondary">Omzet penjualan bersih</div>
            </div>
            <div class="col-6 col-lg-3 admin-ledger-cell d-flex flex-column justify-content-between">
                <div class="small text-slate-600 fw-semibold">Kategori Buku Aktif</div>
                <div class="fs-3 fw-bold text-slate-900 my-1">{{ $summary['total_kategori'] }}</div>
                <div class="small text-secondary">Klasifikasi katalog toko</div>
            </div>
        </div>
    </div>

    {{-- Side-by-Side / Stacked Audit Ledgers --}}
    <div class="row g-4">
        {{-- 1. Tabel Laporan Transaksi Penjualan Bulanan --}}
        <div class="col-12">
            <div class="card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small font-monospace fw-bold text-primary d-block">BAGIAN I &bull; JURNAL PENJUALAN</span>
                        <h2 class="h6 fw-extrabold mb-0">
                            Rekapitulasi Nota Penjualan Bulanan ({{ $namaBulan[$month] ?? $month }} {{ $year }})
                        </h2>
                    </div>
                    <span class="rack-badge font-monospace">{{ $monthlyTransactions->total() }} NOTA</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Kode Nota</th>
                                <th>Pembeli</th>
                                <th>Rincian Buku</th>
                                <th>Tanggal</th>
                                <th>Metode</th>
                                <th>Total Harga</th>
                                <th class="pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyTransactions as $trx)
                                <tr>
                                    <td class="ps-4 font-monospace small fw-bold text-primary">{{ $trx->kode_transaksi }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $trx->user->name ?? '-' }}</div>
                                        <div class="small text-secondary font-monospace">{{ $trx->user->nomor_anggota ?? '-' }}</div>
                                    </td>
                                    <td>
                                        @foreach($trx->items as $item)
                                            <div class="small">{{ $item->book->judul ?? '-' }} ({{ $item->jumlah }}x)</div>
                                        @endforeach
                                    </td>
                                    <td>{{ $trx->tanggal_transaksi?->format('d/m/Y') }}</td>
                                    <td><span class="rack-badge font-monospace">{{ $trx->metode_pembayaran }}</span></td>
                                    <td class="fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="pe-4">
                                        <span class="badge bg-secondary">{{ strtoupper($trx->status) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary py-4">Tidak ada transaksi pada periode bulan ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($monthlyTransactions->hasPages())
                    <div class="card-footer p-3">
                        {{ $monthlyTransactions->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>

        {{-- 2. Tabel Inventaris Stok & Harga Buku --}}
        <div class="col-12">
            <div class="card overflow-hidden">
                <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="small font-monospace fw-bold text-success d-block">BAGIAN II &bull; AUDIT STOK FISIK</span>
                        <h2 class="h6 fw-extrabold mb-0">
                            Inventaris Rak &amp; Akumulasi Penjualan per Judul Buku
                        </h2>
                    </div>
                    <span class="rack-badge font-monospace">{{ $booksInventory->total() }} JUDUL</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Judul Buku &amp; ISBN</th>
                                <th>Laci Kategori</th>
                                <th>Harga Satuan</th>
                                <th>Stok Tersedia</th>
                                <th>Di Keranjang Pembaca</th>
                                <th class="pe-4">Total Terjual</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($booksInventory as $book)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $book->judul }}</div>
                                        <div class="small text-secondary font-monospace">ISBN: {{ $book->isbn ?? '-' }}</div>
                                    </td>
                                    <td><span class="rack-badge">{{ $book->category->nama ?? 'Umum' }}</span></td>
                                    <td><span class="book-price-tag" style="font-size: 0.78rem;">{{ $book->formatted_harga }}</span></td>
                                    <td>
                                        <span class="badge {{ $book->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                            {{ $book->stok }} buku
                                        </span>
                                    </td>
                                    <td>{{ $book->carts_count }} keranjang</td>
                                    <td class="pe-4 fw-bold">{{ (int) ($book->terjual_count ?? 0) }} buku</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-secondary py-4">Belum ada data buku di rak.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($booksInventory->hasPages())
                    <div class="card-footer p-3">
                        {{ $booksInventory->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
