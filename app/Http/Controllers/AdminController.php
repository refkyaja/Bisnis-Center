<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        
        $totalProduk = Produk::count();
        $totalTransaksiHariIni = Transaksi::whereDate('created_at', $today)->count();
        $totalPendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total_harga');
        
        $stokHampirHabis = Produk::where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $stokHabis = Produk::where('stok', '<=', 0)->count();

        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->get();
        $produkTerjualHariIni = 0;
        foreach ($transaksiHariIni as $trx) {
            $items = $trx->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $produkTerjualHariIni += isset($item['qty']) ? (int)$item['qty'] : 0;
                }
            }
        }

        $grafik7HariLabels = [];
        $grafik7HariData = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = Carbon::today()->subDays($i);
            $grafik7HariLabels[] = $tgl->format('d M');
            $grafik7HariData[] = Transaksi::whereDate('created_at', $tgl)->count();
        }

        $semuaTransaksi = Transaksi::all();
        $counterProduk = [];
        foreach ($semuaTransaksi as $trx) {
            $items = $trx->items;
            if (is_array($items)) {
                foreach ($items as $item) {
                    $nama = isset($item['nama']) ? $item['nama'] : 'Produk';
                    $qty = isset($item['qty']) ? (int)$item['qty'] : 0;
                    if (!isset($counterProduk[$nama])) {
                        $counterProduk[$nama] = 0;
                    }
                    $counterProduk[$nama] += $qty;
                }
            }
        }
        arsort($counterProduk);
        $top5ProdukLabels = array_slice(array_keys($counterProduk), 0, 5);
        $top5ProdukData = array_slice(array_values($counterProduk), 0, 5);

        $grafikMingguanLabels = [];
        $grafikMingguanData = [];
        for ($i = 3; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end = Carbon::now()->subWeeks($i)->endOfWeek();
            $grafikMingguanLabels[] = 'Minggu ke-' . (4 - $i);
            $grafikMingguanData[] = Transaksi::whereBetween('created_at', [$start, $end])->sum('total_harga');
        }

        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();
        $produkStokMenipis = Produk::where('stok', '<=', 5)->get();

        $daftarKasir = User::where('role', 'kasir')->get();
        $aktivitasKasir = [];
        foreach ($daftarKasir as $kasir) {
            $totalTrxKasir = Transaksi::where('user_id', $kasir->id)->whereDate('created_at', $today)->count();
            $totalOmsetKasir = Transaksi::where('user_id', $kasir->id)->whereDate('created_at', $today)->sum('total_harga');
            $aktivitasKasir[] = [
                'kasir' => $kasir,
                'total_transaksi' => $totalTrxKasir,
                'total_omset' => $totalOmsetKasir,
            ];
        }

        return view('admin.index', compact(
            'totalProduk',
            'produkTerjualHariIni',
            'totalTransaksiHariIni',
            'totalPendapatanHariIni',
            'stokHampirHabis',
            'stokHabis',
            'grafik7HariLabels',
            'grafik7HariData',
            'top5ProdukLabels',
            'top5ProdukData',
            'grafikMingguanLabels',
            'grafikMingguanData',
            'transaksiTerbaru',
            'produkStokMenipis',
            'aktivitasKasir'
        ));
    }

    public function kasir()
    {
        $kasirs = User::where('role', 'kasir')->get();
        $dataKasir = [];
        foreach ($kasirs as $k) {
            $totalTrx = Transaksi::where('user_id', $k->id)->count();
            $totalPendapatan = Transaksi::where('user_id', $k->id)->sum('total_harga');
            $dataKasir[] = [
                'user' => $k,
                'total_transaksi' => $totalTrx,
                'total_pendapatan' => $totalPendapatan
            ];
        }
        return view('admin.kasir', compact('dataKasir'));
    }

    public function storeKasir(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ], [
            'name.required' => 'Nama kasir wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'kasir',
            'aktif' => true,
        ]);

        return redirect()->route('admin.kasir')->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    public function toggleKasir($id)
    {
        $user = User::where('role', 'kasir')->findOrFail($id);
        $user->aktif = !$user->aktif;
        $user->save();

        return redirect()->route('admin.kasir')->with('success', 'Status akun kasir berhasil diubah.');
    }
}
