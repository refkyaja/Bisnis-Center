@extends('layouts.admin')

@section('header_title', 'Riwayat Transaksi')

@section('content')
<div class="card border-0 shadow-sm p-3 mb-4 rounded-3">
    <form action="{{ route('admin.transaksi') }}" method="GET" class="row g-3">
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Kasir</label>
            <select name="user_id" class="form-select" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
                <option value="">Semua Kasir</option>
                @foreach($kasirList as $k)
                    <option value="{{ $k->id }}" {{ request('user_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Cari Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ request('nama_produk') }}" placeholder="Pensil, Buku..." class="form-control" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
        </div>
        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            <button type="submit" class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 40px; font-size: 0.875rem; border-radius: 8px;">
                <i class="fas fa-search me-1"></i> Terapkan Filter
            </button>
            <a href="{{ route('admin.transaksi') }}" class="btn btn-outline-secondary fw-semibold text-decoration-none d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="height: 40px; font-size: 0.875rem; border-radius: 8px;">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="alert alert-info border-0 shadow-sm d-flex justify-content-between align-items-center mb-4 rounded-3" style="background: #eef7f5; color: #233b33;">
    <span class="fw-medium">Total Pendapatan Terfilter:</span>
    <h4 class="fw-bold mb-0 text-success">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
</div>

<div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">ID Trx</th>
                    <th>Tanggal & Jam</th>
                    <th>Nama Kasir</th>
                    <th>Ringkasan Items</th>
                    <th>Total Bayar</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $t)
                    <tr>
                        <td class="fw-bold ps-3">#{{ $t->id }}</td>
                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary border">{{ $t->user->name ?? 'Kasir' }}</span></td>
                        <td>
                            @if(is_array($t->items))
                                @foreach($t->items as $item)
                                    <span class="badge bg-light text-dark border me-1 mb-1 fw-normal">
                                        {{ $item['nama'] ?? '' }} (x{{ $item['qty'] ?? 1 }})
                                    </span>
                                @endforeach
                            @endif
                        </td>
                        <td class="text-success fw-bold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                        <td class="text-end pe-3">
                            <button class="btn text-white fw-semibold border-0 d-inline-flex align-items-center justify-content-center text-nowrap px-3" style="background-color: #3b5d50; height: 36px; font-size: 0.8125rem; border-radius: 6px;" data-bs-toggle="modal" data-bs-target="#modalDetailTrx{{ $t->id }}">
                                <i class="fas fa-eye me-1"></i> Detail
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Tidak ada riwayat transaksi yang cocok dengan filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach($transaksis as $t)
    <div class="modal fade" id="modalDetailTrx{{ $t->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3 overflow-hidden">
                <div class="modal-header text-white border-0 py-2 px-3" style="background-color: #3b5d50;">
                    <h6 class="modal-title fw-bold mb-0"><i class="fas fa-receipt me-2"></i> Detail Transaksi #{{ $t->id }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="bg-light rounded-3 p-3 mb-3 border">
                        <div class="row g-2 small">
                            <div class="col-6">
                                <span class="text-muted d-block">ID Transaksi:</span>
                                <strong class="text-dark">#{{ $t->id }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted d-block">Tanggal & Waktu:</span>
                                <strong class="text-dark">{{ $t->created_at->format('d F Y, H:i:s') }}</strong>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Nama Kasir:</span>
                                <span class="badge bg-secondary-subtle text-secondary border fw-semibold">{{ $t->user->name ?? 'Kasir' }}</span>
                            </div>
                            <div class="col-6 mt-2">
                                <span class="text-muted d-block">Total Belanja:</span>
                                <strong class="text-success fs-6">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive rounded-2 border mb-0">
                        <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.85rem;">
                            <thead style="background-color: #f8faf9;">
                                <tr>
                                    <th class="py-2 ps-3">Produk</th>
                                    <th class="py-2 text-end">Harga</th>
                                    <th class="py-2 text-center">Qty</th>
                                    <th class="py-2 text-end pe-3">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(is_array($t->items))
                                    @foreach($t->items as $it)
                                        <tr>
                                            <td class="ps-3 fw-medium text-dark">{{ $it['nama'] ?? '' }}</td>
                                            <td class="text-end">Rp {{ number_format($it['harga'] ?? 0, 0, ',', '.') }}</td>
                                            <td class="text-center"><span class="badge bg-light text-dark border">{{ $it['qty'] ?? 0 }}</span></td>
                                            <td class="text-end pe-3 fw-semibold text-dark">Rp {{ number_format($it['subtotal'] ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                            <tfoot style="background-color: #f8faf9;">
                                <tr>
                                    <th colspan="3" class="text-end py-2 pe-2 fw-bold text-dark">Total:</th>
                                    <th class="text-end py-2 pe-3 text-success fw-bold">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
