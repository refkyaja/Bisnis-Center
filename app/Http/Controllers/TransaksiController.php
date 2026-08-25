<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user')->latest();

        if ($request->filled('tgl_mulai')) {
            $query->whereDate('created_at', '>=', $request->tgl_mulai);
        }

        if ($request->filled('tgl_selesai')) {
            $query->whereDate('created_at', '<=', $request->tgl_selesai);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $transaksis = $query->get();

        if ($request->filled('nama_produk')) {
            $namaCari = strtolower($request->nama_produk);
            $transaksis = $transaksis->filter(function ($trx) use ($namaCari) {
                $items = $trx->items;
                if (!is_array($items)) {
                    return false;
                }
                foreach ($items as $item) {
                    if (isset($item['nama']) && str_contains(strtolower($item['nama']), $namaCari)) {
                        return true;
                    }
                }
                return false;
            });
        }

        $totalPendapatan = $transaksis->sum('total_harga');
        $kasirList = User::where('role', 'kasir')->get();

        return view('admin.transaksi', compact('transaksis', 'totalPendapatan', 'kasirList'));
    }
}
