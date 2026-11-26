@extends('layouts.app')

@section('title', 'Tentang Toko : BookFable')

@section('content')
<div class="py-3">
    {{-- Editorial Letterhead / Chapter 1 --}}
    <div class="opac-header-surface p-4 p-lg-5 mb-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="small fw-bold font-monospace text-primary mb-2">CATATAN PUSTAKA &bull; EST. 2026</div>
                <h1 class="display-6 fw-bold font-serif text-slate-900 mb-3">
                    Ruang Teduh bagi Pembaca &amp; Pencinta Buku Cetak
                </h1>
                <p class="text-slate-700 mb-4 lh-lg" style="font-size: 1.02rem;">
                    <strong>BookFable</strong> dikelola layaknya toko buku independen: setiap judul dikatalogkan dengan nomor klasifikasi rak (DDC) dan ISBN-13 yang rapi, stok buku tercatat secara jujur, serta pemesanan dilayani langsung oleh pustakawan dan kasir toko kami.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('books.index') }}" class="btn btn-primary px-4">
                        <i class="bi bi-journal-richtext me-1" aria-hidden="true"></i> Telusuri Rak Katalog
                    </a>
                    <a href="#tata-cara" class="btn btn-soft-secondary px-4">
                        Panduan Pemesanan
                    </a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card p-4" style="background: var(--paper-card); border-left: 4px solid var(--brand-600) !important;">
                    <div class="font-monospace small text-slate-600 mb-1">KARTU ARSIP TOKO</div>
                    <h2 class="h5 fw-bold font-serif mb-3">Jam &amp; Layanan Pustaka</h2>
                    <dl class="row small mb-0 g-2">
                        <dt class="col-5 text-slate-600">Katalog Rak</dt>
                        <dd class="col-7 fw-semibold text-slate-900 mb-0">Sastra, Sains, Sejarah, Filsafat &amp; Teknologi</dd>
                        <dt class="col-5 text-slate-600">Pembayaran</dt>
                        <dd class="col-7 fw-semibold text-slate-900 mb-0">QRIS, Transfer Bank, E-Wallet, Tunai / COD</dd>
                        <dt class="col-5 text-slate-600">Konsultasi</dt>
                        <dd class="col-7 fw-semibold text-slate-900 mb-0">Live Chat Pustakawan &amp; WhatsApp</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Visi & Prinsip Kurasi (Asymmetric 5 / 7 Split) --}}
    <div class="row g-4 mb-5 align-items-stretch">
        <div class="col-lg-5">
            <div class="card h-100 p-4" style="background: var(--paper-warm);">
                <div class="small font-monospace fw-bold text-primary mb-2">BAB I &bull; VISI PUSTAKA</div>
                <h2 class="h4 fw-bold font-serif text-slate-900 mb-3">Menjaga Tradisi Membaca Tetap Hidup</h2>
                <p class="text-slate-700 mb-0 lh-lg">
                    Kami percaya mencari buku seharusnya terasa hangat seperti menyusuri lorong rak kayu di toko buku fisik. Karena itu, setiap buku di BookFable memuat informasi penerbit, tahun terbit, nomor ISBN, kode rak, dan sinopsis yang jelas sebelum Anda memasukkannya ke keranjang.
                </p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100 p-4">
                <div class="small font-monospace fw-bold text-success mb-2">BAB II &bull; PRINSIP LAYANAN KAMI</div>
                <h2 class="h4 fw-bold font-serif text-slate-900 mb-3">Komitmen untuk Setiap Pembaca</h2>
                <ul class="text-slate-700 mb-0 lh-lg ps-3">
                    <li class="mb-2">Kurasi literatur fiksi, klasik, sejarah, filsafat, dan sains komputer dengan pencatatan stok buku secara waktu nyata (*real-time*).</li>
                    <li class="mb-2">Transaksi transparan dengan bukti struk resmi yang dapat dicetak sewaktu-waktu oleh pelanggan maupun kasir toko.</li>
                    <li>Kemudahan bertanya langsung kepada admin toko melalui fitur pesan terkait pesanan atau ketersediaan judul tertentu.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Panduan Pemesanan (4 Langkah Nyata Sesuai Alur Aplikasi) --}}
    <div id="tata-cara" class="card p-4 p-lg-5 mb-5">
        <div class="border-bottom pb-3 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
            <div>
                <div class="small font-monospace fw-bold text-primary">BAB III &bull; ALUR PEMBELIAN</div>
                <h2 class="h4 fw-bold font-serif text-slate-900 mb-0">Cara Memesan Buku di BookFable</h2>
            </div>
            <span class="small text-slate-600">Empat tahap dari rak katalog hingga struk terbit</span>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <div class="col">
                <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm);">
                    <div class="font-monospace fw-bold text-primary mb-2">01 / PILIH EDISI</div>
                    <h3 class="h6 fw-bold font-serif text-slate-900">Cari di Rak Katalog</h3>
                    <p class="small text-slate-700 mb-0">
                        Gunakan pencarian judul, penulis, atau filter kategori DDC untuk melihat detail sinopsis dan sisa stok buku.
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm);">
                    <div class="font-monospace fw-bold text-primary mb-2">02 / KERANJANG</div>
                    <h3 class="h6 fw-bold font-serif text-slate-900">Atur Jumlah &amp; Alamat</h3>
                    <p class="small text-slate-700 mb-0">
                        Masukkan buku ke keranjang, sesuaikan jumlah buku, dan simpan alamat pengiriman rumah atau kantor Anda.
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm);">
                    <div class="font-monospace fw-bold text-primary mb-2">03 / PEMBAYARAN</div>
                    <h3 class="h6 fw-bold font-serif text-slate-900">Checkout &amp; Konfirmasi</h3>
                    <p class="small text-slate-700 mb-0">
                        Pilih metode pembayaran (QRIS, Transfer, E-Wallet, atau COD) dan hubungi admin via Live Chat bila ada catatan khusus.
                    </p>
                </div>
            </div>
            <div class="col">
                <div class="p-3 rounded-3 h-100 border" style="background: var(--paper-warm);">
                    <div class="font-monospace fw-bold text-primary mb-2">04 / STRUK RESMI</div>
                    <h3 class="h6 fw-bold font-serif text-slate-900">Verifikasi &amp; Cetak Struk</h3>
                    <p class="small text-slate-700 mb-0">
                        Setelah diverifikasi pengelola toko, status pesanan menjadi selesai dan struk pembelian siap dicetak atau disimpan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Meja Pustakawan / Kontak Admin --}}
    <div class="card p-4 p-lg-5" style="background: #2B1E17; color: #FBF8F3; border-color: #4A352A !important;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h2 class="h3 fw-bold font-serif mb-2" style="color: #FBF8F3;">Mencari Judul Buku atau Butuh Bantuan Pesanan?</h2>
                <p class="mb-0" style="color: #E6DDD3;">
                    Pustakawan dan admin toko kami siap melayani konsultasi ketersediaan stok maupun pengiriman buku Anda melalui pesan langsung.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                @auth
                    <a href="{{ route('chat.index') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-chat-dots-fill me-1" aria-hidden="true"></i> Buka Live Chat Toko
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Masuk untuk Live Chat
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
