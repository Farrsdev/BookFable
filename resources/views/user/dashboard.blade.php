@extends('layouts.app')

@section('title', 'Dashboard Pelanggan : BookFable')

@section('content')
    @php
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    @endphp

    {{-- Top Split: Reader's Desk Ledger (Left) + Library Stamp Passport (Right) --}}
    <div class="row g-4 mb-4 align-items-stretch">
        <div class="col-lg-8">
            <div class="bookshop-signboard p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <span class="drawer-brass-plate mb-2 d-inline-block">BUKU CATATAN PEMBACA</span>
                            <h1 class="h2 fw-extrabold text-slate-900 mb-1">
                                Meja Baca <span class="text-gradient-brand">{{ $user->name }}</span>
                            </h1>
                            <p class="text-slate-600 small mb-0">
                                Ringkasan keranjang bacaan, pengeluaran buku, dan arsip struk pembelian Anda.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-journal-richtext" aria-hidden="true"></i> Ke Lorong Katalog
                            </a>
                            <a href="{{ route('cart.index') }}" class="btn btn-soft-primary btn-sm">
                                <i class="bi bi-basket2-fill" aria-hidden="true"></i> Keranjang ({{ $cartItemCount }})
                            </a>
                        </div>
                    </div>

                    {{-- Three Tactile Bookplate Stat Stamps --}}
                    <div class="row g-3 my-1 align-items-stretch">
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm); border-left: 4px solid var(--brand-600) !important;">
                                <div class="small text-slate-600 fw-semibold">Di Keranjang</div>
                                <div class="fs-4 fw-extrabold text-primary my-1">{{ $cartItemCount }} Buku</div>
                                <div class="small text-slate-600" style="font-size: 0.74rem;">Siap di-checkout</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm); border-left: 4px solid var(--shelf-ledge) !important;">
                                <div class="small text-slate-600 fw-semibold">Riwayat Pesanan</div>
                                <div class="fs-4 fw-extrabold text-slate-900 my-1">{{ $transactionCount }} Nota</div>
                                <div class="small text-slate-600" style="font-size: 0.74rem;">Total transaksi tercatat</div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm); border-left: 4px solid var(--library-green) !important;">
                                <div class="small text-slate-600 fw-semibold">Belanja Selesai</div>
                                <div class="fs-5 fw-extrabold text-success my-1">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</div>
                                <div class="small text-slate-600" style="font-size: 0.74rem;">Total pesanan lunas</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Period Filter Strip --}}
                <form method="GET" action="{{ route('dashboard') }}" class="row g-2 align-items-center mt-3 pt-3 border-top" style="border-top-style: dashed !important;">
                    <div class="col-auto">
                        <span class="small fw-bold text-slate-700">
                            <i class="bi bi-calendar3 text-primary me-1" aria-hidden="true"></i> Arsip Bulan:
                        </span>
                    </div>
                    <div class="col-sm-4 col-md-3">
                        <select name="month" class="form-select form-select-sm" aria-label="Pilih bulan transaksi">
                            <option value="">-- Semua Bulan --</option>
                            @foreach($namaBulan as $num => $label)
                                <option value="{{ $num }}" @selected((int) ($month ?? 0) === $num)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-sm-3 col-md-3">
                        <select name="year" class="form-select form-select-sm" aria-label="Pilih tahun transaksi">
                            <option value="">-- Semua Tahun --</option>
                            @foreach(range((int) date('Y'), 2023) as $yr)
                                <option value="{{ $yr }}" @selected((int) ($year ?? 0) === $yr)>{{ $yr }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm px-3">Tampilkan</button>
                        @if(!empty($month) || !empty($year))
                            <a href="{{ route('dashboard') }}" class="btn btn-soft-danger btn-sm" aria-label="Reset filter bulan">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        {{-- Ex-Libris Member Card Bookplate --}}
        <div class="col-lg-4">
            <div class="ex-libris-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                        <span class="drawer-brass-plate">EX-LIBRIS &bull; BOOKFABLE</span>
                        <i class="bi bi-bookmark-star-fill text-primary fs-5" aria-hidden="true"></i>
                    </div>

                    <div class="p-3 rounded-3 mb-3 text-white" style="background: #2B1E17; border-left: 5px solid #8C2D19;">
                        <div class="small font-monospace" style="font-size: 0.7rem; color: #D8CBB8;">NOMOR INDUK ANGGOTA</div>
                        <div class="fs-5 fw-bold font-monospace mb-2" style="color: #FBF8F3;">{{ $user->nomor_anggota }}</div>
                        <div class="d-flex justify-content-between small pt-2 border-top border-light border-opacity-10">
                            <div>
                                <div style="font-size: 0.68rem; color: #D8CBB8;">PEMILIK KARTU</div>
                                <div class="fw-bold">{{ $user->name }}</div>
                            </div>
                            <div class="text-end">
                                <div style="font-size: 0.68rem; color: #D8CBB8;">STATUS</div>
                                <div class="fw-bold">Member Aktif</div>
                            </div>
                        </div>
                    </div>

                    <p class="small text-slate-600 mb-3">{{ $accountInfo['message'] }}</p>
                </div>

                <a href="{{ route('member.card') }}" class="btn btn-soft-primary w-100">
                    <i class="bi bi-printer" aria-hidden="true"></i> Buka &amp; Cetak Kartu Member
                </a>
            </div>
        </div>
    </div>

    {{-- Recent Orders Ledger --}}
    <div class="card overflow-hidden">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-journal-check text-primary fs-5" aria-hidden="true"></i>
                <h2 class="h6 fw-bold text-slate-900 mb-0">Catatan Pesanan Terbaru Saya</h2>
            </div>
            <a href="{{ route('transactions.index') }}" class="btn btn-soft-primary btn-sm">Lihat Semua Nota</a>
        </div>
        <div class="card-body p-4">
            @forelse($recentTransactions as $trx)
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center p-3 mb-2 rounded-3 border" style="background: var(--paper-warm);">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="rack-badge font-monospace">{{ $trx->kode_transaksi }}</span>
                            <span class="book-price-tag">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</span>
                            <span class="badge bg-secondary">{{ strtoupper($trx->status) }}</span>
                        </div>
                        <div class="small text-slate-600">
                            Tanggal: {{ $trx->tanggal_transaksi?->format('d-m-Y') }} &bull;
                            {{ $trx->total_item }} buku ({{ $trx->metode_pembayaran }})
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-2 mt-md-0">
                        <a href="{{ route('transactions.receipt', $trx) }}" class="btn btn-soft-secondary btn-sm">
                            <i class="bi bi-receipt" aria-hidden="true"></i> Struk Pembelian
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-4 text-slate-600">
                    <i class="bi bi-journal-bookmark fs-2 d-block mb-1 text-primary opacity-50" aria-hidden="true"></i>
                    Anda belum memiliki transaksi pembelian buku.
                </div>
            @endforelse
        </div>
        @if($recentTransactions->hasPages())
            <div class="card-footer py-3 px-4 mt-auto">
                {{ $recentTransactions->links('pagination.bookstore') }}
            </div>
        @endif
    </div>
@endsection
