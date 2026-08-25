<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pembayaran #{{ $transaksi->id }} — Bisnis Center</title>
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background-color: #f8f9fa;
            color: #000;
        }
        .struk-card {
            max-width: 320px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border: 1px dashed #ccc;
        }
        @media print {
            body {
                background: #fff;
            }
            .struk-card {
                border: none;
                margin: 0;
                width: 100%;
                max-width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="struk-card">
        <div class="text-center mb-3">
            <h5 class="fw-bold mb-0">BISNIS CENTER</h5>
            <small class="d-block">Toko Peralatan Sekolah</small>
            <small class="text-muted">Jl. Pendidikan No. 1</small>
        </div>

        <div class="border-top border-bottom py-2 mb-2 small">
            <div>No. Trx: #{{ $transaksi->id }}</div>
            <div>Waktu: {{ $transaksi->created_at->format('d/m/Y H:i') }}</div>
            <div>Kasir: {{ $transaksi->user->name ?? 'Kasir' }}</div>
        </div>

        <table class="w-100 mb-2 small">
            <tbody>
                @if(is_array($transaksi->items))
                    @foreach($transaksi->items as $item)
                        <tr>
                            <td colspan="2" class="fw-bold">{{ $item['nama'] ?? '' }}</td>
                        </tr>
                        <tr>
                            <td class="ps-2">{{ $item['qty'] ?? 1 }} x Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <div class="border-top pt-2 small">
            <div class="d-flex justify-content-between fw-bold">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="text-center mt-4 small text-muted">
            <div>*** TERIMA KASIH ***</div>
            <div>Barang yang sudah dibeli tidak dapat ditukar</div>
        </div>

        <div class="text-center mt-3 no-print">
            <button class="btn btn-sm btn-primary me-1" onclick="window.print()">Cetak Struk</button>
            <button class="btn btn-sm btn-secondary" onclick="window.close()">Tutup</button>
        </div>
    </div>

</body>
</html>
