@extends('layouts.admin')

@section('header_title', 'Laporan Penjualan')

@section('content')
<div class="card border-0 shadow-sm p-3 mb-4 rounded-3">
    <form action="{{ route('admin.laporan') }}" method="GET" class="d-flex flex-column flex-lg-row gap-2 align-items-stretch align-items-lg-end">
        @csrf
        <div style="min-width: 170px;" class="flex-grow-1 flex-lg-grow-0">
            <label class="form-label small text-muted mb-1">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" value="{{ $tglMulai }}" class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
        </div>
        <div style="min-width: 170px;" class="flex-grow-1 flex-lg-grow-0">
            <label class="form-label small text-muted mb-1">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" value="{{ $tglSelesai }}" class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center mt-2 mt-lg-0">
            <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;">
                <i class="fas fa-filter me-1"></i> Tampilkan Laporan
            </button>
            <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #dc3545; height: 40px; font-size: 0.875rem; border-radius: 8px;" formaction="{{ route('admin.laporan.pdf') }}" formmethod="POST">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </button>
            <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #198754; height: 40px; font-size: 0.875rem; border-radius: 8px;" formaction="{{ route('admin.laporan.excel') }}" formmethod="POST">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3">
            <small class="text-muted d-block mb-1">Total Pendapatan</small>
            <h4 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3">
            <small class="text-muted d-block mb-1">Total Transaksi</small>
            <h4 class="fw-bold text-dark mb-0">{{ $totalTransaksi }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3">
            <small class="text-muted d-block mb-1">Produk Terjual (Keluar)</small>
            <h4 class="fw-bold text-dark mb-0">{{ $totalProdukTerjual }} pcs</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3">
            <small class="text-muted d-block mb-1">Sisa Stok Gudang</small>
            <h4 class="fw-bold text-dark mb-0">{{ $totalStokTersedia }} pcs</h4>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4 rounded-3 overflow-hidden">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="fw-bold mb-0 text-dark">Rincian Transaksi Periode {{ \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y') }}</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Trx</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Total Belanja</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $index => $trx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">#{{ $trx->id }}</td>
                        <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary border">{{ $trx->user->name ?? 'Kasir' }}</span></td>
                        <td class="text-success fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Tidak ada transaksi pada periode yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
