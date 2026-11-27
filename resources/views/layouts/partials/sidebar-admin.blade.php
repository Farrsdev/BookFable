@php
    \App\Models\Transaction::syncPendingTransactions();
    $pendingTransactionsCount = \App\Models\Transaction::where('status', 'menunggu')->count();
    $unreadChatCount = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
@endphp

{{-- Minimalist Warm Linen & Espresso Sidebar --}}
<aside class="admin-sidebar d-flex flex-column flex-shrink-0 p-3 no-print" id="adminSidebar" aria-label="Menu Navigasi Admin">
    {{-- Clean Minimalist Brand Header --}}
    <a href="{{ route('dashboard') }}" class="sidebar-brand-box d-flex align-items-center gap-2 text-decoration-none mb-3">
        <span class="brand-logo-box flex-shrink-0" style="width: 36px; height: 36px; box-shadow: none; border-radius: 8px;">
            <i class="bi bi-book-half fs-6" aria-hidden="true"></i>
        </span>
        <div class="overflow-hidden">
            <div class="fw-bold text-slate-900 text-truncate" style="font-size: 1.02rem; line-height: 1.2;">BookFable</div>
            <div class="text-slate-600" style="font-size: 0.72rem;">Panel Pengelola</div>
        </div>
    </a>

    {{-- Navigation Groups --}}
    <div class="sidebar-menu-wrapper flex-grow-1 overflow-y-auto py-1">
        <div class="sidebar-section-label">Operasional</div>
        <ul class="nav nav-pills flex-column gap-1 mb-3">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                    <span>Ringkasan Toko</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                   href="{{ route('transactions.index') }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-receipt-cutoff" aria-hidden="true"></i>
                        <span>Transaksi &amp; Kasir</span>
                    </span>
                    @if($pendingTransactionsCount > 0)
                        <span class="badge rounded-pill bg-primary" title="{{ $pendingTransactionsCount }} pesanan menunggu konfirmasi">{{ $pendingTransactionsCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center justify-content-between {{ request()->routeIs('chat.*') ? 'active' : '' }}"
                   href="{{ route('chat.index') }}">
                    <span class="d-flex align-items-center gap-2">
                        <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                        <span>Pesan Pelanggan</span>
                    </span>
                    @if($unreadChatCount > 0)
                        <span class="badge rounded-pill bg-primary" title="{{ $unreadChatCount }} pesan belum dibaca">{{ $unreadChatCount }}</span>
                    @endif
                </a>
            </li>
        </ul>

        <div class="sidebar-section-label">Katalog &amp; Arsip</div>
        <ul class="nav nav-pills flex-column gap-1 mb-2">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('home', 'books.*') ? 'active' : '' }}"
                   href="{{ route('books.index') }}">
                    <i class="bi bi-journal-richtext" aria-hidden="true"></i>
                    <span>Katalog Buku</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                   href="{{ route('reports.index') }}">
                    <i class="bi bi-bar-chart" aria-hidden="true"></i>
                    <span>Laporan Bulanan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('users.*') ? 'active' : '' }}"
                   href="{{ route('users.index') }}">
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Data Pelanggan</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                   href="{{ route('profile.edit') }}">
                    <i class="bi bi-person-gear" aria-hidden="true"></i>
                    <span>Profil Akun</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- Minimalist Admin Profile Footer --}}
    <div class="sidebar-footer-card mt-auto">
        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('profile.edit') }}" class="d-flex align-items-center gap-2 overflow-hidden text-decoration-none" title="Edit Profil Admin">
                <span class="avatar-chip flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <div class="lh-sm text-truncate">
                    <div class="fw-bold text-slate-900 text-truncate" style="font-size: 0.8rem;">
                        {{ auth()->user()->name }}
                    </div>
                    <div class="font-monospace text-slate-600" style="font-size: 0.68rem;">
                        {{ auth()->user()->nomor_anggota }}
                    </div>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="ms-2 flex-shrink-0 m-0">
                @csrf
                <button type="button" class="btn btn-soft-secondary btn-sm p-1 logout-confirm-trigger"
                    data-bs-toggle="modal" data-bs-target="#logoutConfirmationModal"
                    title="Keluar / Logout" aria-label="Keluar atau Logout" style="width: 32px; height: 32px;">
                    <i class="bi bi-power" aria-hidden="true"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
