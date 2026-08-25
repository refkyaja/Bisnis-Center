<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $produks = Produk::latest()->take(4)->get();
        return view('index', compact('produks'));
    }

    public function shop(Request $request)
    {
        $query = Produk::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $produks = $query->latest()->get();
        $kategoriList = Produk::select('kategori')->distinct()->pluck('kategori');

        return view('shop', compact('produks', 'kategoriList'));
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $produks = Produk::latest()->take(4)->get();
        return view('services', compact('produks'));
    }

    public function contact()
    {
        return view('contact');
    }
}
