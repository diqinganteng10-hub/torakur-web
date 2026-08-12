<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Testimoni;

class DashboardController extends Controller
{
    public function index()
    {
        $stat = [
            'total_produk' => Produk::count(),
            'produk_habis' => Produk::where('stok', 0)->count(),
            'total_kategori' => Kategori::count(),
            'total_testimoni' => Testimoni::count(),
            'testimoni_menunggu' => Testimoni::where('tampilkan', false)->count(),
        ];

        $produkTerbaru = Produk::with('kategori')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stat', 'produkTerbaru'));
    }
}
