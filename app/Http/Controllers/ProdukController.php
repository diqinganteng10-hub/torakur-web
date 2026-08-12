<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Halaman Katalog Produk — sesuai wireframe 2:
     * filter kategori (panel kiri) + urutkan harga + grid produk + paginasi.
     */
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->where('stok', '>', 0);

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        match ($request->input('urutkan')) {
            'termurah' => $query->orderBy('harga', 'asc'),
            'termahal' => $query->orderBy('harga', 'desc'),
            'terbaru' => $query->latest(),
            default => $query->orderBy('nama_produk'),
        };

        $produks = $query->paginate(6)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('produk.index', compact('produks', 'kategoris'));
    }

    /**
     * Halaman Detail Produk & Cara Pesan — sesuai wireframe 3.
     */
    public function show(Produk $produk)
    {
        $produk->load(['kategori', 'testimonis' => fn ($q) => $q->where('tampilkan', true)->latest('tanggal')]);

        $produkLain = Produk::where('id_kategori', $produk->id_kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->where('stok', '>', 0)
            ->take(3)
            ->get();

        // Susun pesan WhatsApp otomatis agar pelanggan tinggal kirim (wireframe: tombol "Pesan via WhatsApp")
        $pesanWa = "Halo Torakur, saya ingin memesan:%0A"
            . "- {$produk->nama_produk} (1x {$produk->harga_format})%0A%0A"
            . "Mohon info ketersediaan dan ongkos kirimnya. Terima kasih.";

        $waNumber = config('torakur.whatsapp_number');
        $waLink = "https://wa.me/{$waNumber}?text={$pesanWa}";

        return view('produk.show', compact('produk', 'produkLain', 'waLink'));
    }
}
