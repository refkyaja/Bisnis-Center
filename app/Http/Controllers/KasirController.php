<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KasirController extends Controller
{
    public function index()
    {
        $produks = Produk::where('stok', '>', 0)->get();
        return view('kasir.index', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
        ], [
            'items.required' => 'Keranjang transaksi tidak boleh kosong.',
            'items.min' => 'Pilih minimal 1 produk.',
        ]);

        $totalHarga = 0;
        $itemsData = [];

        foreach ($request->items as $item) {
            $produk = Produk::find($item['id']);
            if (!$produk || $produk->stok < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok produk ' . ($produk ? $produk->nama : '') . ' tidak mencukupi.'
                ], 422);
            }

            $subtotal = $produk->harga * $item['qty'];
            $totalHarga += $subtotal;

            $itemsData[] = [
                'id' => $produk->id,
                'nama' => $produk->nama,
                'harga' => (float)$produk->harga,
                'qty' => (int)$item['qty'],
                'subtotal' => (float)$subtotal,
            ];

            $produk->stok -= $item['qty'];
            $produk->save();
        }

        $transaksi = Transaksi::create([
            'user_id' => Auth::id(),
            'total_harga' => $totalHarga,
            'items' => $itemsData,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil disimpan.',
            'transaksi_id' => $transaksi->id
        ]);
    }

    public function struk($id)
    {
        $transaksi = Transaksi::with('user')->findOrFail($id);
        return view('kasir.struk', compact('transaksi'));
    }
}
