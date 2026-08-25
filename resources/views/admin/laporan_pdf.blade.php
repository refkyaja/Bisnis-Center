<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bisnis Center</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #3b5d50;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0 0 5px 0;
            color: #3b5d50;
            font-size: 20px;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            color: #555;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #cccccc;
            padding: 7px 9px;
            text-align: left;
        }
        th {
            background-color: #3b5d50;
            color: #ffffff;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-end {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .fw-bold {
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            width: 100%;
            font-size: 11px;
            color: #666;
        }
        .footer-left {
            float: left;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN BISNIS CENTER</h2>
        <p>Periode {{ \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">No</th>
                <th style="width: 15%;">ID Trx</th>
                <th style="width: 25%;">Waktu</th>
                <th style="width: 25%;">Kasir</th>
                <th style="width: 27%;" class="text-end">Total Belanja</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksis as $index => $trx)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="fw-bold">#{{ $trx->id }}</td>
                    <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->user->name ?? 'Kasir' }}</td>
                    <td class="text-end fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end">TOTAL PENDAPATAN:</th>
                <th class="text-end">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <div class="footer-left">
            <p>Dicetak pada {{ $waktuCetak }} oleh {{ $namaAdmin }}</p>
        </div>
        <div class="clear"></div>
    </div>
</body>
</html>
