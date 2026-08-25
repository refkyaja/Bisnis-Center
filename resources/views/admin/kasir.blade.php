@extends('layouts.admin')

@section('header_title', 'Kelola Akun Kasir')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <button type="button" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#modalTambahKasir">
        <i class="fas fa-user-plus me-1"></i> Tambah Akun Kasir
    </button>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Kasir</th>
                    <th>Email / Username</th>
                    <th>Status</th>
                    <th>Jumlah Transaksi</th>
                    <th>Total Omset Hasil</th>
                    <th class="text-end">Aksi Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataKasir as $dk)
                    <tr>
                        <td class="fw-bold text-dark">{{ $dk['user']->name }}</td>
                        <td>{{ $dk['user']->email }}</td>
                        <td>
                            @if($dk['user']->aktif)
                                <span class="badge bg-success-subtle text-success border">Aktif</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border">Nonaktif</span>
                            @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $dk['total_transaksi'] }} Transaksi</span></td>
                        <td class="text-success fw-bold">Rp {{ number_format($dk['total_pendapatan'], 0, ',', '.') }}</td>
                        <td class="text-end text-nowrap">
                            <form action="{{ route('admin.kasir.toggle', $dk['user']->id) }}" method="POST" class="d-inline m-0 p-0">
                                @csrf
                                @if($dk['user']->aktif)
                                    <button type="submit" class="btn btn-sm btn-light text-danger border rounded-2 px-2 py-1" title="Nonaktifkan Kasir" onclick="return confirm('Nonaktifkan akun kasir ini?')">
                                        <i class="fas fa-user-slash me-1"></i> Nonaktifkan
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-light text-success border rounded-2 px-2 py-1" title="Aktifkan Kasir" onclick="return confirm('Aktifkan kembali akun kasir ini?')">
                                        <i class="fas fa-user-check me-1"></i> Aktifkan
                                    </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada akun kasir terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambahKasir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.kasir.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Akun Kasir Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Email / Username</label>
                        <input type="email" name="email" class="form-control" placeholder="kasir1@bisniscenter.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Password Initial</label>
                        <input type="password" name="password" class="form-control" placeholder="******" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #3b5d50;">Simpan Akun Kasir</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
