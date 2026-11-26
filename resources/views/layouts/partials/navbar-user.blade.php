@php
    \App\Models\Transaction::syncPendingTransactions();
    $cartCount = (int) auth()->user()->carts()->sum('jumlah');
    $userPendingCount = (int) auth()->user()->transactions()->where('status', 'menunggu')->count();
@endphp

<div class="navbar-nav flex-column flex-lg-row flex-lg-nowrap align-items-stretch align-items-lg-center justify-content-center mx-lg-auto gap-2 gap-xl-4 my-2 my-lg-0">
    <a class="nav-pill-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
        href="{{ route('dashboard') }}">
        <i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard
    </a>

    <a class="nav-pill-link {{ request()->routeIs('home', 'books.*') ? 'active' : '' }}"
        href="{{ route('books.index') }}">
        <i class="bi bi-journal-richtext" aria-hidden="true"></i> Katalog Buku
    </a>

    <a class="nav-pill-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
        href="{{ route('transactions.index') }}">
        <i class="bi bi-receipt" aria-hidden="true"></i> Transaksi Saya
        @if($userPendingCount > 0)
            <span class="badge rounded-pill bg-warning text-dark ms-1" title="{{ $userPendingCount }} pesanan menunggu diproses">{{ $userPendingCount }}</span>
        @endif
    </a>
</div>

<div class="d-flex align-items-center justify-content-between justify-content-lg-end gap-3 my-2 my-lg-0 flex-shrink-0">
    <a href="{{ route('cart.index') }}" class="btn btn-soft-primary btn-sm position-relative px-3" title="Keranjang Belanja">
        <i class="bi bi-basket2-fill me-1" aria-hidden="true"></i> Keranjang
        <span data-cart-count-badge class="{{ $cartCount > 0 ? 'badge rounded-pill bg-danger ms-1' : 'text-slate-500 ms-1' }}">{{ $cartCount > 0 ? $cartCount : '(0)' }}</span>
    </a>

    <div class="dropdown">
        <button class="btn btn-soft-secondary btn-sm dropdown-toggle d-inline-flex align-items-center gap-2 py-1 ps-1 pe-3"
            type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu Akun {{ auth()->user()->name }}">
            <span class="avatar-chip" style="width: 30px; height: 30px; font-size: 0.8rem;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </span>
            <span class="fw-bold text-slate-900 text-truncate" style="max-width: 115px; font-size: 0.84rem;">
                {{ auth()->user()->name }}
            </span>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow border mt-2 p-2 rounded-3" style="min-width: 230px; background: var(--paper-card); border-color: var(--shelf-border) !important;">
            <li class="px-3 py-2 border-bottom mb-1">
                <div class="fw-bold text-slate-900 small text-truncate">{{ auth()->user()->name }}</div>
                <div class="text-slate-600 font-monospace" style="font-size: 0.72rem;">{{ auth()->user()->nomor_anggota }}</div>
            </li>
            <li>
                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-semibold {{ request()->routeIs('member.card') ? 'active' : '' }}"
                    href="{{ route('member.card') }}">
                    <i class="bi bi-person-vcard text-primary" aria-hidden="true"></i> Kartu Member Saya
                </a>
            </li>
            <li>
                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-semibold {{ request()->routeIs('profile.edit') ? 'active' : '' }}"
                    href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-gear text-primary" aria-hidden="true"></i> Edit Profil Akun
                </a>
            </li>
            <li>
                <a class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-semibold {{ request()->routeIs('about') ? 'active' : '' }}"
                    href="{{ route('about') }}">
                    <i class="bi bi-info-circle text-primary" aria-hidden="true"></i> About Us
                </a>
            </li>
            <li><hr class="dropdown-divider my-1"></li>
            <li>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="button" class="dropdown-item rounded-2 py-2 d-flex align-items-center gap-2 small fw-semibold text-danger logout-confirm-trigger"
                        data-bs-toggle="modal" data-bs-target="#logoutConfirmationModal">
                        <i class="bi bi-power" aria-hidden="true"></i> Keluar / Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
</div>
