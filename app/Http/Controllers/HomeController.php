<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Testimoni;

class HomeController extends Controller
{
    public function index()
    {
        // Produk unggulan untuk ditampilkan di Beranda (wireframe: "Produk Unggulan")
        $produkUnggulan = Produk::where('unggulan', true)
            ->where('stok', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        // Testimoni yang sudah dimoderasi admin, terbaru 3 (wireframe: "Testimoni & Cara Pesan")
        $testimonis = Testimoni::where('tampilkan', true)
            ->latest('tanggal')
            ->take(3)
            ->get();

        // Statistik singkat untuk kartu "Tentang Torakur"
        $statistik = [
            'jumlah_ulasan' => Testimoni::where('tampilkan', true)->count(),
            'rating_rata' => round(Testimoni::where('tampilkan', true)->avg('rating') ?? 5, 1),
        ];

        return view('home', compact('produkUnggulan', 'testimonis', 'statistik'));
    }
}
