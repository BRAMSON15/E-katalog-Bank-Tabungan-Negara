@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading mb-0"><i class="bi bi-archive me-2"></i>Kelola Data Barang</div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalKategori">
            <i class="bi bi-tags me-1"></i>Kelola Kategori
        </button>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i>Tambah Barang
        </button>
    </div>
</div>

<!-- Search & Bulk Actions -->
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.barang.index') }}" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control" 
                               placeholder="Cari nama barang atau kategori..." 
                               value="{{ $search ?? '' }}">
                        <button type="submit" class="btn btn-primary">Cari</button>
                        @if($search)
                            <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary">Reset</a>
                        @endif
                    </div>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <button type="button" id="btnBulkDelete" class="btn btn-danger" style="display:none;" onclick="confirmBulkDelete()">
                    <i class="bi bi-trash me-1"></i>Hapus <span id="selectedCount">0</span> Barang
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3" style="width:40px;">
                        <input type="checkbox" id="checkAll" class="form-check-input">
                    </th>
                    <th>#</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($barangs as $b)
                <tr>
                    <td class="ps-3">
                        <input type="checkbox" class="form-check-input barang-checkbox" value="{{ $b->id }}">
                    </td>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <img src="{{ $b->gambar_url }}" class="rounded shadow-sm" style="width: 40px; height: 40px; object-fit: cover;">
                            </div>
                            <div>{{ $b->nama_barang }}</div>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background:var(--btn-blue-light);color:var(--btn-blue);">
                            {{ $b->kategori->nama_kategori }}
                        </span>
                    </td>
                    <td>{{ $b->satuan }}</td>
                    <td>
                        @if($b->stok == 0)
                            <span class="badge bg-danger">Habis</span>
                        @elseif($b->stok <= 10)
                            <span class="badge bg-warning text-dark">{{ $b->stok }}</span>
                        @else
                            <span class="badge bg-success">{{ $b->stok }}</span>
                        @endif
                    </td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $b->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.barang.destroy', $b) }}" class="d-inline"
                              onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit{{ $b->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content">
                        <div class="modal-header" style="border-bottom:3px solid var(--btn-blue);">
                            <h5 class="modal-title">Edit Barang</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="{{ route('admin.barang.update', $b) }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="modal-body row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Kategori</label>
                                    <select name="kategori_id" class="form-select" required>
                                        @foreach($kategoris as $k)
                                            <option value="{{ $k->id }}" {{ $b->kategori_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" value="{{ $b->nama_barang }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Satuan</label>
                                    <input type="text" name="satuan" class="form-control" value="{{ $b->satuan }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold">Stok</label>
                                    <input type="number" name="stok" class="form-control" value="{{ $b->stok }}" min="0" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="2">{{ $b->deskripsi }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Gambar Barang</label>
                                    @if($b->gambar)
                                        <div class="mb-2">
                                            <img src="{{ $b->gambar_url }}" class="img-thumbnail" style="width: 100px;">
                                        </div>
                                    @endif
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div></div>
                </div>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">
                    @if($search)
                        Tidak ada barang yang cocok dengan pencarian "{{ $search }}".
                    @else
                        Belum ada barang.
                    @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header" style="border-bottom:3px solid var(--btn-blue);">
            <h5 class="modal-title">Tambah Barang</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.barang.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-body row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Satuan</label>
                    <input type="text" name="satuan" class="form-control" value="pcs" required>
                </div>
                <div class="col-6">
                    <label class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stok" class="form-control" value="0" min="0" required>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Gambar Barang</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div></div>
</div>

<!-- Form Bulk Delete (Hidden) -->
<form id="formBulkDelete" method="POST" action="{{ route('admin.barang.bulk-delete') }}" style="display:none;">
    @csrf
</form>

<!-- Modal Kelola Kategori (Agar tetap bisa edit kategori) -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog modal-lg border-0 shadow">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom:3px solid var(--btn-blue);">
                <h5 class="modal-title fw-bold">Data Kategori Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="text-muted">Daftar Kategori yang Tersedia</h6>
                    <button class="btn btn-sm btn-primary" onclick="toggleFormKategori()">+ Tambah Kategori</button>
                </div>
                
                <form id="formTambahKategori" method="POST" action="{{ route('admin.kategori.store') }}" class="mb-4 d-none">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori Baru" required>
                        <button class="btn btn-primary" type="submit">Simpan</button>
                    </div>
                </form>

                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Jlh Barang</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategoris as $k)
                        <tr>
                            <td>{{ $k->nama_kategori }}</td>
                            <td>{{ $k->barangs_count }} item</td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link btn-sm text-danger p-0" onsubmit="return confirm('Hapus kategori?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFormKategori() {
        document.getElementById('formTambahKategori').classList.toggle('d-none');
    }

// Check All
document.getElementById('checkAll').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.barang-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
    updateBulkDeleteButton();
});

// Individual Checkbox
document.querySelectorAll('.barang-checkbox').forEach(cb => {
    cb.addEventListener('change', updateBulkDeleteButton);
});

function updateBulkDeleteButton() {
    const checked = document.querySelectorAll('.barang-checkbox:checked');
    const btn = document.getElementById('btnBulkDelete');
    const count = document.getElementById('selectedCount');
    
    if (checked.length > 0) {   
        btn.style.display = 'inline-block';
        count.textContent = checked.length;
    } else {
        btn.style.display = 'none';
        document.getElementById('checkAll').checked = false;
    }
}

function confirmBulkDelete() {
    const checked = document.querySelectorAll('.barang-checkbox:checked');
    const ids = Array.from(checked).map(cb => cb.value);
    
    if (confirm(`Hapus ${ids.length} barang yang dipilih? Tindakan ini tidak dapat dibatalkan.`)) {
        // Buat form dinamis dengan multiple input
        const form = document.getElementById('formBulkDelete');
        form.innerHTML = '@csrf';
        
        ids.forEach(id => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;
            form.appendChild(input);
        });
        
        form.submit();
    }
}
</script>
@endsection
