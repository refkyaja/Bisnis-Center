<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Mpdf\Mpdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tglMulai = $request->input('tgl_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tglSelesai = $request->input('tgl_selesai', Carbon::now()->toDateString());

        $transaksis = Transaksi::whereDate('created_at', '>=', $tglMulai)
            ->whereDate('created_at', '<=', $tglSelesai)
            ->with('user')
            ->latest()
            ->get();

        $totalPendapatan = $transaksis->sum('total_harga');
        $totalTransaksi = $transaksis->count();
        $totalProdukTerjual = 0;

        $produkTerjualMap = [];

        foreach ($transaksis as $trx) {
            $items = $trx->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
                    $nama = isset($item['nama']) ? $item['nama'] : 'Produk';
                    $totalProdukTerjual += $qty;

                    if (!isset($produkTerjualMap[$nama])) {
                        $produkTerjualMap[$nama] = 0;
                    }
                    $produkTerjualMap[$nama] += $qty;
                }
            }
        }

        arsort($produkTerjualMap);
        $produkTerbanyak = key($produkTerjualMap) ?: '-';

        $totalStokTersedia = Produk::sum('stok');

        return view('admin.laporan', compact(
            'transaksis',
            'tglMulai',
            'tglSelesai',
            'totalPendapatan',
            'totalTransaksi',
            'totalProdukTerjual',
            'produkTerbanyak',
            'totalStokTersedia'
        ));
    }

    public function exportPdf(Request $request)
    {
        $tglMulai = $request->input('tgl_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tglSelesai = $request->input('tgl_selesai', Carbon::now()->toDateString());

        $transaksis = Transaksi::whereDate('created_at', '>=', $tglMulai)
            ->whereDate('created_at', '<=', $tglSelesai)
            ->with('user')
            ->latest()
            ->get();

        $totalPendapatan = $transaksis->sum('total_harga');
        $namaAdmin = auth()->user()->name ?? 'Admin';
        $waktuCetak = Carbon::now()->translatedFormat('d F Y H:i');

        $html = view('admin.laporan_pdf', compact(
            'transaksis',
            'tglMulai',
            'tglSelesai',
            'totalPendapatan',
            'namaAdmin',
            'waktuCetak'
        ))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 15,
            'margin_right' => 15,
            'margin_top' => 15,
            'margin_bottom' => 15,
        ]);

        $mpdf->WriteHTML($html);
        $namaFile = 'Laporan_BC_' . $tglMulai . '_' . $tglSelesai . '.pdf';

        return response($mpdf->Output($namaFile, 'D'))
            ->header('Content-Type', 'application/pdf');
    }

    public function exportExcel(Request $request)
    {
        $tglMulai = $request->input('tgl_mulai', Carbon::now()->startOfMonth()->toDateString());
        $tglSelesai = $request->input('tgl_selesai', Carbon::now()->toDateString());

        $transaksis = Transaksi::whereDate('created_at', '>=', $tglMulai)
            ->whereDate('created_at', '<=', $tglSelesai)
            ->with('user')
            ->latest()
            ->get();

        $totalPendapatan = $transaksis->sum('total_harga');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan BC');

        $sheet->mergeCells('A1:E1');
        $sheet->setCellValue('A1', 'LAPORAN BISNIS CENTER');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('3B5D50'));
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:E2');
        $sheet->setCellValue('A2', 'Periode ' . Carbon::parse($tglMulai)->format('d/m/Y') . ' — ' . Carbon::parse($tglSelesai)->format('d/m/Y'));
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(11);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headers = ['No', 'ID Trx', 'Waktu', 'Kasir', 'Total Belanja'];
        $sheet->fromArray($headers, null, 'A4');

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '3B5D50']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ];
        $sheet->getStyle('A4:E4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(25);

        $rowNum = 5;
        foreach ($transaksis as $index => $trx) {
            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, '#' . $trx->id);
            $sheet->setCellValue('C' . $rowNum, $trx->created_at->format('d/m/Y H:i'));
            $sheet->setCellValue('D' . $rowNum, $trx->user->name ?? 'Kasir');
            $sheet->setCellValue('E' . $rowNum, $trx->total_harga);

            $sheet->getStyle('E' . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $rowNum)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $rowNum++;
        }

        $sheet->mergeCells('A' . $rowNum . ':D' . $rowNum);
        $sheet->setCellValue('A' . $rowNum, 'TOTAL PENDAPATAN');
        $sheet->setCellValue('E' . $rowNum, $totalPendapatan);

        $totalStyle = [
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EEF7F5']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ];
        $sheet->getStyle('A' . $rowNum . ':E' . $rowNum)->applyFromArray($totalStyle);
        $sheet->getStyle('E' . $rowNum)->getNumberFormat()->setFormatCode('#,##0');

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ];
        $sheet->getStyle('A4:E' . $rowNum)->applyFromArray($styleArray);

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $namaFile = 'Laporan_BC_' . $tglMulai . '_' . $tglSelesai . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
