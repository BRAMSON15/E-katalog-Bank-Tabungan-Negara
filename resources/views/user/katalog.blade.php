@extends('layouts.app')
@section('content')
<div class="hero-banner mb-4">
    <div class="hero-banner-inner">
        <div class="row align-items-center g-0">
            <div class="col-lg-8 p-4 p-md-5">
                <div class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm" style="font-size: 0.75rem; letter-spacing: 1px;">
                    <i class="bi bi-stars me-1"></i> WELCOME TO BTN E-KATALOG
                </div>
                <h1 class="display-5 fw-bold text-white mb-2">Pusat Permintaan ATK</h1>
                <p class="text-white opacity-75 lead mb-4">Temukan kebutuhan alat tulis kantor Anda dengan cepat dan mudah. Kelola pengadaan perlengkapan kerja Anda secara efisien.</p>
                <!-- <div class="d-flex gap-2">
                    <a href="{{ route('user.permintaan.create') }}" class="btn btn-light btn-lg px-4 rounded-pill fw-bold text-primary shadow">
                        <i class="bi bi-cart-plus me-1"></i> Buat Permintaan
                    </a>
                    <a href="{{ route('user.permintaan.index') }}" class="btn btn-outline-light btn-lg px-4 rounded-pill fw-semibold border-white/30">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Saya
                    </a>
                </div> -->
            </div>
            <div class="col-lg-4 d-none d-lg-flex justify-content-center p-5">
                <div class="hero-icon-container">
                    <i class="bi bi-grid-1x2-fill"></i>
                </div>
            </div>
        </div>
        <div class="hero-banner-accent"></div>
    </div>
</div>

<!-- Filter Kategori -->
<div class="category-wrapper mb-4">
    <div class="category-header mb-3 d-flex align-items-center gap-2">
        <div class="category-icon-bg">
            <i class="bi bi-tag-fill"></i>
        </div>
        <div>
            <div class="fw-bold text-dark lh-1">Pilih Kategori</div>
            <small class="text-muted" style="font-size: 0.7rem;">Temukan barang berdasarkan jenisnya</small>
        </div>
    </div>
    <div class="category-scroll-container">
        <div class="category-pills-inner">
            <button class="category-pill active" data-filter="all">
                <i class="bi bi-grid-fill me-1"></i> Semua
            </button>
            @foreach($kategoris as $k)
                <button class="category-pill" data-filter="{{ $k->id }}">
                    {{ $k->nama_kategori }}
                </button>
            @endforeach
        </div>
    </div>
</div>

<div class="row g-4" id="katalogGrid">
    @forelse($barangs as $b)
        <div class="col-xl-3 col-md-4 col-sm-6 barang-card" data-kategori="{{ $b->kategori_id }}">
            <div class="card h-100 border-0 shadow-sm transition-hover product-card">
                <!-- Product Image Header -->
                <div class="product-image-container">
                    @if($b->gambar)
                        <img src="{{ $b->gambar_url }}" alt="{{ $b->nama_barang }}">
                    @else
                        <div class="no-image-placeholder">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    @endif
                    <div class="product-category-overlay">
                        {{ $b->kategori->nama_kategori }}
                    </div>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <!-- Item Name -->
                    <h6 class="fw-bold text-dark mb-2 product-title" title="{{ $b->nama_barang }}">
                        {{ $b->nama_barang }}
                    </h6>
                    
                    <!-- Stock Status -->
                    <div class="mb-3">
                        @if($b->stok == 0)
                            <div class="stock-status out">
                                <span class="dot"></span> Stok Habis
                            </div>
                        @elseif($b->stok <= 5)
                            <div class="stock-status warning">
                                <span class="dot"></span> Stok Terbatas ({{ $b->stok }})
                            </div>
                        @else
                            <div class="stock-status available">
                                <span class="dot"></span> Tersedia: {{ $b->stok }} {{ $b->satuan }}
                            </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div class="product-description text-muted small mb-4 flex-grow-1">
                        {{ $b->deskripsi ?? 'Tidak ada deskripsi barang.' }}
                    </div>

                    <!-- Action -->
                    <a href="{{ route('user.permintaan.create', ['barang_id' => $b->id]) }}" 
                       class="btn btn-primary w-100 rounded-pill btn-select {{ $b->stok == 0 ? 'disabled' : '' }}">
                        <i class="bi bi-plus-lg me-1"></i>Pilih Barang
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="bi bi-archive text-muted" style="font-size: 5rem; opacity: 0.3;"></i>
            </div>
            <h4 class="text-muted">Gudang Kosong</h4>
            <p class="text-secondary">Belum ada barang yang diposting oleh admin atau stok sedang kosong.</p>
        </div>
    @endforelse
</div>

<style>
    /* Hero Banner Styles */
    .hero-banner {
        background: #fff;
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        border: 1px solid #eee;
    }
    .hero-banner-inner {
        background: linear-gradient(135deg, var(--btn-blue) 0%, var(--btn-blue-dark) 100%);
        position: relative;
    }
    .hero-banner-accent {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: var(--btn-red);
    }
    .hero-icon-container {
        width: 140px;
        height: 140px;
        background: #fff;
        border-radius: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: var(--btn-blue);
        transform: rotate(-5deg);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        z-index: 1;
    }
    .hero-banner .btn-light:hover {
        background: #fff;
        transform: scale(1.05);
        color: var(--btn-blue-dark) !important;
    }
    .hero-banner .btn-outline-light:hover {
        background: rgba(255,255,255,0.1);
    }
    .hero-banner .btn {
        transition: all 0.3s ease;
    }

    /* Category Styles */
    .category-wrapper {
        background: #fff;
        padding: 1.25rem;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .category-icon-bg {
        width: 36px;
        height: 36px;
        background: var(--btn-blue-light);
        color: var(--btn-blue);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }
    .category-scroll-container {
        overflow-x: auto;
        padding-bottom: 5px;
        scrollbar-width: thin;
        scrollbar-color: var(--btn-blue-light) transparent;
    }
    .category-scroll-container::-webkit-scrollbar {
        height: 4px;
    }
    .category-scroll-container::-webkit-scrollbar-thumb {
        background: var(--btn-blue-light);
        border-radius: 10px;
    }
    .category-pills-inner {
        display: flex;
        gap: 0.75rem;
        width: max-content;
    }
    .category-pill {
        white-space: nowrap;
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        border: 1px solid #eef2f7;
        background: #fff;
        color: #666;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .category-pill:hover {
        background: #f8fbff;
        border-color: var(--btn-blue);
        color: var(--btn-blue);
    }
    .category-pill.active {
        background: var(--btn-blue);
        border-color: var(--btn-blue);
        color: #fff;
        box-shadow: 0 4px 10px rgba(0, 102, 174, 0.2);
    }

    /* Product Card Styles */
    .product-card {
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f0f4f8 !important;
        background: #fff;
    }
    .product-image-container {
        height: 200px;
        position: relative;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 1.5rem;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-image-container img {
        transform: scale(1.1);
    }
    .no-image-placeholder {
        font-size: 3rem;
        color: var(--btn-blue-light);
    }
    .product-category-overlay {
        position: absolute;
        top: 1rem;
        left: 1rem;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(4px);
        padding: 0.35rem 0.8rem;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 800;
        color: var(--btn-blue);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .product-title {
        height: 2.8rem;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.4;
    }
    .stock-status {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .stock-status .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 8px;
    }
    .stock-status.available { background: #ecfdf5; color: #065f46; }
    .stock-status.available .dot { background: #10b981; box-shadow: 0 0 10px #10b981; }
    .stock-status.warning { background: #fffbeb; color: #92400e; }
    .stock-status.warning .dot { background: #f59e0b; box-shadow: 0 0 10px #f59e0b; }
    .stock-status.out { background: #fef2f2; color: #991b1b; }
    .stock-status.out .dot { background: #ef4444; }

    .product-description {
        height: 3rem;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.5;
        margin-bottom: 1.5rem !important;
    }

    .btn-select {
        padding: 0.75rem;
        font-weight: 700;
        font-size: 0.9rem;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }
    .btn-select:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 102, 174, 0.3);
    }

    .transition-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .transition-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        border-color: var(--btn-blue-light) !important;
    }
</style>
@endsection

@section('scripts')
<script src="{{ asset('js/katalog.js') }}"></script>
@endsection
