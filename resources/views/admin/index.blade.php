@extends('layouts.admin')

@section('header_title', 'Dashboard Admin')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Total Produk</small>
            <h4 class="fw-bold text-dark mb-0">{{ $totalProduk }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Terjual Hari Ini</small>
            <h4 class="fw-bold text-dark mb-0">{{ $produkTerjualHariIni }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Transaksi Hari Ini</small>
            <h4 class="fw-bold text-dark mb-0">{{ $totalTransaksiHariIni }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Pendapatan Hari Ini</small>
            <h5 class="fw-bold text-dark mb-0">Rp {{ number_format($totalPendapatanHariIni, 0, ',', '.') }}</h5>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Stok Menipis (<=5)</small>
            <h4 class="fw-bold text-dark mb-0">{{ $stokHampirHabis }}</h4>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="card border-0 shadow-sm bg-white p-3 text-center rounded-3 h-100 d-flex flex-column justify-content-center" style="min-height: 105px;">
            <small class="text-muted d-block mb-1">Stok Habis (0)</small>
            <h4 class="fw-bold text-dark mb-0">{{ $stokHabis }}</h4>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-chart-line me-2 text-primary"></i> Transaksi 7 Hari Terakhir</h6>
            <canvas id="chart7Hari" height="180"></canvas>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-chart-bar me-2 text-success"></i> Top 5 Produk Terlaris</h6>
            <canvas id="chartTopProduk" height="180"></canvas>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-coins me-2 text-warning"></i> Grafik Pendapatan Mingguan</h6>
            <canvas id="chartPendapatanMingguan" height="100"></canvas>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0"><i class="fas fa-receipt me-2 text-info"></i> 5 Transaksi Terbaru</h6>
                <a href="{{ route('admin.transaksi') }}" class="text-decoration-none fw-semibold text-dark small bg-transparent p-0 border-0">Lihat semua &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Kasir</th>
                            <th>Tanggal & Jam</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                            <tr>
                                <td>#{{ $trx->id }}</td>
                                <td><span class="badge bg-secondary">{{ $trx->user->name ?? 'Kasir' }}</span></td>
                                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada transaksi recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3 mb-4">
            <h6 class="fw-bold mb-3 text-danger"><i class="fas fa-exclamation-triangle me-2"></i> Peringatan Stok Menipis</h6>
            <ul class="list-group list-group-flush">
                @forelse($produkStokMenipis as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-bold">{{ $p->nama }}</div>
                            <small class="text-muted">{{ $p->kategori }}</small>
                        </div>
                        <span class="badge bg-danger rounded-pill">Sisa {{ $p->stok }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Semua produk dalam kondisi stok aman.</li>
                @endforelse
            </ul>
        </div>

        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3"><i class="fas fa-user-clock me-2 text-primary"></i> Aktivitas Kasir Hari Ini</h6>
            <ul class="list-group list-group-flush">
                @forelse($aktivitasKasir as $ak)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <div class="fw-bold">{{ $ak['kasir']->name }}</div>
                            <small class="text-muted">{{ $ak['total_transaksi'] }} transaksi</small>
                        </div>
                        <span class="badge bg-success">Rp {{ number_format($ak['total_omset'], 0, ',', '.') }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Belum ada aktivitas kasir hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx7Hari = document.getElementById('chart7Hari').getContext('2d');
    new Chart(ctx7Hari, {
        type: 'line',
        data: {
            labels: {!! json_encode($grafik7HariLabels) !!},
            datasets: [{
                label: 'Jumlah Transaksi',
                data: {!! json_encode($grafik7HariData) !!},
                borderColor: '#0b5ed7',
                backgroundColor: 'rgba(11, 94, 215, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: { responsive: true }
    });

    const ctxTop = document.getElementById('chartTopProduk').getContext('2d');
    new Chart(ctxTop, {
        type: 'bar',
        data: {
            labels: {!! json_encode($top5ProdukLabels) !!},
            datasets: [{
                label: 'Qty Terjual',
                data: {!! json_encode($top5ProdukData) !!},
                backgroundColor: '#198754'
            }]
        },
        options: { responsive: true }
    });

    const ctxMingguan = document.getElementById('chartPendapatanMingguan').getContext('2d');
    new Chart(ctxMingguan, {
        type: 'bar',
        data: {
            labels: {!! json_encode($grafikMingguanLabels) !!},
            datasets: [{
                label: 'Total Omset (Rp)',
                data: {!! json_encode($grafikMingguanData) !!},
                backgroundColor: '#ffc107'
            }]
        },
        options: { responsive: true }
    });
});
</script>
@endsection
