@extends('layouts.app')
@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i></a>
    <div class="page-heading mb-0"><i class="bi bi-cart-plus me-2"></i>Buat Permintaan Barang</div>
</div>

<form method="POST" action="{{ route('user.permintaan.store') }}">
    @csrf

    @php
        $stokRendah = $barangs->filter(fn($b) => $b->stok > 0 && $b->stok <= 10);
    @endphp

    @if($stokRendah->count() > 0)
    <div class="alert alert-warning border-0 shadow-sm mb-4 p-3" style="background: #fff9db; border-left: 5px solid #fab005 !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            </div>
            <div>
                <h6 class="alert-heading mb-1 fw-bold text-dark">Peringatan: Stok Terbatas!</h6>
                <p class="mb-0 small text-muted">Barang berikut memiliki stok <strong>≤ 10 unit</strong>. Harap sesuaikan jumlah permintaan Anda.</p>
                <div class="mt-2 d-flex flex-wrap gap-2">
                    @foreach($stokRendah->take(8) as $b)
                        <span class="badge bg-white text-dark border fw-normal">
                             {{ $b->nama_barang }}: <span class="text-danger fw-bold">{{ $b->stok }}</span>
                        </span>
                    @endforeach
                    @if($stokRendah->count() > 8)
                        <span class="badge bg-white text-muted border fw-normal">+{{ $stokRendah->count() - 8 }} lainnya</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white d-flex align-items-center gap-2 py-3 border-bottom">
            <i class="bi bi-person-badge fs-5" style="color:var(--btn-blue)"></i>
            <span class="fw-bold">Informasi Peminta</span>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Nama Peminta</label>
                    <input type="text" name="nama_peminta" class="form-control" value="{{ old('nama_peminta') }}" placeholder="Masukkan nama peminta" required>
                    @error('nama_peminta')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold text-muted mb-1">Divisi / Bagian</label>
                    <select name="divisi" class="form-select" required>
                        <option value="">-- Pilih Divisi --</option>
                        <option value="Divisi Operasition" {{ old('divisi') == 'Divisi Operation' ? 'selected' : '' }}>Divisi Operation</option>
                        <option value="Divisi Bisnis" {{ old('divisi') == 'Divisi Bisnis' ? 'selected' : '' }}>Divisi Bisnis</option>
                        <option value="Divisi BBD dan Collection" {{ old('divisi') == 'Divisi BBD dan Collection' ? 'selected' : '' }}>Divisi BBD dan Collection</option>
                    </select>
                    @error('divisi')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3 border-0 shadow-sm">
        <div class="card-header bg-white d-flex align-items-center gap-2 py-3 border-bottom">
            <i class="bi bi-list-check fs-5" style="color:var(--btn-blue)"></i>
            <span class="fw-bold">Item yang Diminta</span>
        </div>
        <div class="card-body bg-light/30">
            <div id="itemList">
                <div class="row g-3 mb-3 item-row align-items-start p-3 bg-white rounded border mx-0 shadow-sm">
                    <div class="col-auto">
                        <div class="barang-preview" style="width: 60px; height: 60px;">
                            <img src="{{ asset('images/no-image.png') }}" class="img-thumbnail w-100 h-100 object-fit-cover shadow-sm barang-img">
                        </div>
                    </div>
                    <div class="col">
                        <div class="row g-2">
                            <div class="col-md-8">
                                <label class="small text-muted fw-semibold mb-1">Pilih Barang</label>
                                <select name="barang_id[]" class="form-select barang-select" required>
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" data-gambar="{{ $b->gambar_url }}" data-satuan="{{ $b->satuan }}">
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="mt-2 d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary-subtle text-secondary border stock-badge">
                                        Stok: <span class="stock-count">-</span>
                                    </span>
                                    <div class="stok-warning" style="display:none;">
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle">
                                            <i class="bi bi-exclamation-triangle-fill me-1"></i>Stok Terbatas (≤ 10)
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted fw-semibold mb-1">Jumlah</label>
                                <div class="input-group">
                                    <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="0" min="1" required>
                                    <span class="input-group-text bg-light small text-muted unit-text">-</span>
                                </div>
                                <small class="text-danger stok-error mt-1" style="display:none;">
                                    <i class="bi bi-x-circle me-1"></i>Melebihi stok
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto pt-4">
                        <button type="button" class="btn btn-outline-danger btn-sm remove-row" disabled>
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="text-center mt-3">
                <button type="button" id="addItem" class="btn btn-outline-primary btn-sm px-4 rounded-pill">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Baris Barang
                </button>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-send me-1"></i>Kirim Permintaan
        </button>
        <a href="{{ route('user.katalog') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    window.barangsData = @json($barangs);
</script>
<script src="{{ asset('js/permintaan-create.js') }}"></script>
@endsection
