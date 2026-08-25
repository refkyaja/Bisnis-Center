@extends('layouts.admin')

@section('header_title', 'Kelola Produk')

@section('content')
<div class="card border-0 shadow-sm p-3 mb-4 rounded-3">
    <div class="d-flex flex-column flex-lg-row gap-2 justify-content-between align-items-stretch align-items-lg-center">
        <form action="{{ route('admin.produk') }}" method="GET" class="d-flex flex-column flex-md-row gap-2 flex-grow-1 align-items-stretch align-items-md-center">
            <div class="flex-grow-1" style="min-width: 180px;">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
            </div>
            <div style="min-width: 160px;">
                <select name="kategori" class="form-select" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.produk') }}" class="btn btn-outline-secondary fw-semibold text-decoration-none d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
                    Reset
                </a>
            </div>
        </form>
        <div>
            <button type="button" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3 w-100 w-lg-auto" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalTambahProduk">
                <i class="fas fa-plus me-1"></i> Tambah Produk
            </button>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 70px;">Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produks as $p)
                    <tr>
                        <td>
                            <img src="{{ $p->foto ? Storage::url($p->foto) : asset('assets/images/placeholder-alattulis.png') }}" class="rounded" style="width: 46px; height: 46px; object-fit: cover;" alt="{{ $p->nama }}">
                        </td>
                        <td class="fw-bold text-dark">{{ $p->nama }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary border px-2 py-1">{{ $p->kategori }}</span></td>
                        <td class="text-success fw-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            @if($p->stok <= 0)
                                <span class="badge bg-danger-subtle text-danger border">Habis (0)</span>
                            @elseif($p->stok <= 5)
                                <span class="badge bg-warning-subtle text-dark border">Menipis ({{ $p->stok }})</span>
                            @else
                                <span class="badge bg-success-subtle text-success border">{{ $p->stok }}</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1">
                                <button type="button" class="btn btn-sm btn-light text-warning border rounded-2 px-2 py-1" data-bs-toggle="modal" data-bs-target="#modalEditProduk{{ $p->id }}" title="Edit Produk">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger border rounded-2 px-2 py-1" title="Hapus Produk">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEditProduk{{ $p->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('admin.produk.update', $p->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">Edit Produk</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Nama Produk</label>
                                            <input type="text" name="nama" class="form-control" value="{{ $p->nama }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Kategori</label>
                                            <input type="text" name="kategori" class="form-control" value="{{ $p->kategori }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-3">
                                                <label class="form-label small text-muted">Harga (Rp)</label>
                                                <input type="number" name="harga" class="form-control" value="{{ (int)$p->harga }}" required>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <label class="form-label small text-muted">Stok</label>
                                                <input type="number" name="stok" class="form-control" value="{{ $p->stok }}" required>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small text-muted">Ganti Foto (Opsional)</label>
                                            <input type="file" name="foto" class="form-control">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn text-white fw-semibold" style="background-color: #3b5d50;">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada produk terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Produk Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" placeholder="Contoh: Pensil 2B Joyko" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="Contoh: Alat Tulis" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small text-muted">Harga (Rp)</label>
                            <input type="number" name="harga" class="form-control" placeholder="3000" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small text-muted">Stok</label>
                            <input type="number" name="stok" class="form-control" placeholder="50" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Foto Produk</label>
                        <input type="file" name="foto" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #3b5d50;">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
