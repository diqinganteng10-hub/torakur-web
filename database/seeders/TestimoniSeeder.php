<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;
use App\Models\Testimoni;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        $produkBalado = Produk::where('nama_produk', 'Kripik Balado')->first();
        $produkSingkong = Produk::where('nama_produk', 'Kripik Singkong Original')->first();
        $produkTempe = Produk::where('nama_produk', 'Kripik Tempe Renyah')->first();

        $data = [
            [
                'id_produk' => $produkSingkong?->id_produk,
                'nama_tampilan' => 'Rina W.',
                'rating' => 5,
                'komentar' => 'Pengiriman cepat dan kripiknya masih fresh dan renyah saat sampai. Recommended banget buat oleh-oleh!',
                'tanggal' => now()->subDays(12),
            ],
            [
                'id_produk' => $produkBalado?->id_produk,
                'nama_tampilan' => 'Ahmad S.',
                'rating' => 4,
                'komentar' => 'Rasa baladonya pas, tidak terlalu pedas tapi tetap nendang. Anak-anak di rumah suka.',
                'tanggal' => now()->subDays(20),
            ],
            [
                'id_produk' => $produkTempe?->id_produk,
                'nama_tampilan' => 'Dewi P.',
                'rating' => 5,
                'komentar' => 'Enak dan worth it buat oleh-oleh dari Bandungan, kemasannya juga rapi jadi aman dibawa jauh.',
                'tanggal' => now()->subDays(5),
            ],
        ];

        foreach ($data as $d) {
            Testimoni::create($d);
        }
    }
}
