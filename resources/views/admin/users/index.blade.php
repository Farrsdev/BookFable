@extends('layouts.app')

@section('title', 'Daftar Pengguna Terdaftar : BookFable')

@section('content')
    {{-- Member Registry Header & Integrated Search Bar --}}
    <div class="bookshop-signboard p-4 mb-4">
        <div class="row align-items-center justify-content-between g-3">
            <div class="col-lg-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="drawer-brass-plate">ARSIP KEANGGOTAAN PUSTAKA</span>
                    <span class="small font-monospace text-slate-600">
                        &bull; <strong>{{ $totalMembers }}</strong> Pelanggan Terdaftar
                    </span>
                </div>
                <h1 class="h3 fw-extrabold text-slate-900 mb-0">
                    Buku Induk <span class="text-gradient-brand">Anggota &amp; Pembaca</span>
                </h1>
            </div>

            <div class="col-lg-6">
                <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2">
                    <div class="opac-search-bar d-flex align-items-center ps-3 flex-grow-1">
                        <i class="bi bi-search text-primary me-2" aria-hidden="true"></i>
                        <input type="text" name="search" class="form-control ps-1"
                            placeholder="Cari nama anggota, email, nomor member, atau telepon..."
                            value="{{ request('search') }}" aria-label="Cari pengguna">
                    </div>
                    <button type="submit" class="btn btn-primary px-4">Cari</button>
                    @if(request()->filled('search'))
                        <a href="{{ route('users.index') }}" class="btn btn-soft-danger" title="Reset" aria-label="Reset pencarian pengguna">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Registry Ledger Table --}}
    <div class="card overflow-hidden">
        <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
            <span class="small font-monospace fw-bold text-primary">DAFTAR PEMEGANG KARTU ANGGOTA</span>
            <span class="rack-badge font-monospace">HALAMAN {{ $users->currentPage() }}</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Pemegang Kartu</th>
                        <th>Kontak Terdaftar</th>
                        <th>Status Peran</th>
                        <th>Catatan Pembelian</th>
                        <th>Terdaftar Sejak</th>
                        <th class="pe-4 text-end">Arsip Kartu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 text-slate-500 font-monospace small" style="width: 55px;">
                                #{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                            </td>

                            <td style="min-width: 210px;">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="avatar-chip" style="width: 40px; height: 40px; background: {{ $user->role === 'admin' ? '#231811' : 'var(--brand-soft)' }}; color: {{ $user->role === 'admin' ? '#F6EAD4' : 'var(--brand-600)' }};">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="fw-bold text-slate-900">{{ $user->name }}</div>
                                        <span class="rack-badge font-monospace text-slate-600 mt-1" style="font-size: 0.7rem;">
                                            {{ $user->nomor_anggota }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="text-slate-800 small fw-medium">
                                    <i class="bi bi-envelope text-primary me-1" aria-hidden="true"></i> {{ $user->email }}
                                </div>
                                @if($user->telepon)
                                    <div class="text-slate-600 small mt-1 font-monospace" style="font-size: 0.78rem;">
                                        <i class="bi bi-telephone text-muted me-1" aria-hidden="true"></i> {{ $user->telepon }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if($user->role === 'admin')
                                    <span class="drawer-brass-plate">
                                        <i class="bi bi-shield-lock-fill me-1" aria-hidden="true"></i>PENGELOLA
                                    </span>
                                @else
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                        <i class="bi bi-person-badge me-1" aria-hidden="true"></i>Pelanggan
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="small fw-bold text-slate-900">
                                    {{ $user->transactions_count }} Nota Transaksi
                                </div>
                                <div class="small text-slate-600 mt-1">
                                    Akumulasi: <span class="book-price-tag" style="font-size: 0.75rem;">Rp {{ number_format((float) ($user->total_belanja ?? 0), 0, ',', '.') }}</span>
                                </div>
                            </td>

                            <td class="text-slate-700 small font-monospace" style="white-space: nowrap; font-size: 0.78rem;">
                                {{ $user->created_at?->format('d M Y, H:i') ?? '-' }}
                            </td>

                            <td class="pe-4 text-end" style="white-space: nowrap;">
                                <a href="{{ route('member.card', $user) }}" class="btn btn-soft-primary btn-sm" title="Lihat Kartu Member">
                                    <i class="bi bi-person-vcard me-1" aria-hidden="true"></i> Kartu Member
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-slate-600">
                                <i class="bi bi-people fs-2 d-block mb-2 text-muted" aria-hidden="true"></i>
                                Tidak ditemukan data anggota yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="mt-4">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
@endsection
