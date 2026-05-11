@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-heading mb-0"><i class="bi bi-people me-2"></i>Kelola User / Bidang</div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i>Tambah User
    </button>
</div>


<!-- Info Card -->
<div class="card mb-4" style="border-left: 4px solid var(--btn-blue);">
    <div class="card-body py-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle fs-5" style="color:var(--btn-blue)"></i>
            <div class="small">
                <strong>Kelola akun user/bidang</strong> yang dapat mengakses katalog ATK dan membuat permintaan barang.
                Akun admin tidak ditampilkan di sini.
            </div>
        </div>
    </div>
</div>

<!-- Tabel User -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">#</th>
                    <th>Username</th>
                    <th>Lantai</th>
                    <th>Nama Bidang</th>
                    <th>Total Permintaan</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr>
                    <td class="ps-3">{{ $loop->iteration }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div style="width:32px;height:32px;background:var(--btn-blue-light);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-person-fill" style="color:var(--btn-blue);font-size:0.9rem;"></i>
                            </div>
                            <strong>{{ $u->username }}</strong>
                        </div>
                    </td>
                    <td>
                        <span class="badge" style="background:var(--btn-blue);color:#fff;">
                            <i class="bi bi-building me-1"></i>Lantai {{ $u->lantai }}
                        </span>
                    </td>
                    <td>{{ $u->nama_bidang }}</td>
                    <td>
                        <span class="badge" style="background:var(--btn-blue-light);color:var(--btn-blue);">
                            {{ $u->permintaans_count }} permintaan
                        </span>
                    </td>
                    <td class="text-muted small">{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $u->id }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form method="POST" action="{{ route('admin.user.destroy', $u) }}" class="d-inline"
                              onsubmit="return confirm('Hapus user ini? Semua permintaan terkait akan tetap ada.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit{{ $u->id }}" tabindex="-1">
                    <div class="modal-dialog"><div class="modal-content">
                        <div class="modal-header" style="border-bottom:3px solid var(--btn-blue);">
                            <h5 class="modal-title">Edit User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form method="POST" action="{{ route('admin.user.update', $u) }}">
                            @csrf @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Lantai</label>
                                    <select name="lantai" class="form-select" required>
                                        <option value="1" {{ $u->lantai == '1' ? 'selected' : '' }}>Lantai 1</option>
                                        <option value="2" {{ $u->lantai == '2' ? 'selected' : '' }}>Lantai 2</option>
                                        <option value="3" {{ $u->lantai == '3' ? 'selected' : '' }}>Lantai 3</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Username</label>
                                    <input type="text" name="username" class="form-control" value="{{ $u->username }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nama Bidang</label>
                                    <input type="text" name="nama_bidang" class="form-control" value="{{ $u->nama_bidang }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                                    <small class="text-muted">Minimal 6 karakter</small>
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
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                        Belum ada user terdaftar.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header" style="border-bottom:3px solid var(--btn-blue);">
            <h5 class="modal-title">Tambah User Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form method="POST" action="{{ route('admin.user.store') }}">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Lantai</label>
                    <select name="lantai" class="form-select" required>
                        <option value="">-- Pilih Lantai --</option>
                        <option value="1">Lantai 1</option>
                        <option value="2">Lantai 2</option>
                        <option value="3">Lantai 3</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Contoh: lantai3" required>
                    <small class="text-muted">Username untuk login</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Bidang</label>
                    <input type="text" name="nama_bidang" class="form-control" placeholder="Contoh: Bidang Lantai 3" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div></div>
</div>
@endsection
