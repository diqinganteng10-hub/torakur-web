<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $singkong = Kategori::where('nama_kategori', 'Kripik Singkong')->first();
        $balado = Kategori::where('nama_kategori', 'Kripik Balado')->first();
        $tempe = Kategori::where('nama_kategori', 'Kripik Tempe')->first();
        $paket = Kategori::where('nama_kategori', 'Paket Oleh-Oleh')->first();

        $produks = [
            [
                'id_kategori' => $singkong->id_kategori,
                'nama_produk' => 'Kripik Singkong Original',
                'deskripsi' => 'Kripik singkong pilihan dengan rasa gurih alami, digoreng segar setiap hari tanpa perisa tambahan. Renyah dan cocok untuk semua usia.',
                'harga' => 18000,
                'stok' => 50,
                'label_rasa' => 'Gurih',
                'unggulan' => true,
            ],
            [
                'id_kategori' => $balado->id_kategori,
                'nama_produk' => 'Kripik Balado',
                'deskripsi' => 'Kripik singkong dengan balutan bumbu cabai merah khas Jawa Tengah, perpaduan rasa pedas dan manis yang pas.',
                'harga' => 22000,
                'stok' => 40,
                'label_rasa' => 'Pedas',
                'unggulan' => true,
            ],
            [
                'id_kategori' => $tempe->id_kategori,
                'nama_produk' => 'Kripik Tempe Renyah',
                'deskripsi' => 'Tempe kedelai pilihan, diiris tipis dan digoreng garing, gurih alami tanpa vetsin berlebih. Tahan lama dan cocok untuk oleh-oleh jarak jauh.',
                'harga' => 16000,
                'stok' => 45,
                'label_rasa' => 'Gurih',
                'unggulan' => true,
            ],
            [
                'id_kategori' => $paket->id_kategori,
                'nama_produk' => 'Paket Oleh-Oleh Campur',
                'deskripsi' => 'Kombinasi 4 varian kripik terlaris dalam satu kemasan hadiah, praktis dan hemat untuk dibawa pulang bersama keluarga.',
                'harga' => 55000,
                'stok' => 25,
                'label_rasa' => 'Favorit',
                'unggulan' => true,
            ],
            [
                'id_kategori' => $singkong->id_kategori,
                'nama_produk' => 'Kripik Singkong Manis Gurih',
                'deskripsi' => 'Perpaduan rasa manis dan gurih pada kripik singkong, favorit anak-anak dan cocok untuk oleh-oleh keluarga.',
                'harga' => 19000,
                'stok' => 0,
                'label_rasa' => 'Manis',
                'unggulan' => false,
            ],
            [
                'id_kategori' => $balado->id_kategori,
                'nama_produk' => 'Kripik Balado Extra Pedas',
                'deskripsi' => 'Versi lebih pedas dari Kripik Balado, cocok untuk pencinta rasa menantang. Level pedas 3 dari 3.',
                'harga' => 24000,
                'stok' => 30,
                'label_rasa' => 'Pedas',
                'unggulan' => false,
            ],
            [
                'id_kategori' => $tempe->id_kategori,
                'nama_produk' => 'Kripik Tempe Original',
                'deskripsi' => 'Tempe kedelai pilihan diolah dengan resep sederhana khas rumahan Bandungan.',
                'harga' => 15000,
                'stok' => 35,
                'label_rasa' => 'Gurih',
                'unggulan' => false,
            ],
            [
                'id_kategori' => $paket->id_kategori,
                'nama_produk' => 'Paket Hampers Torakur',
                'deskripsi' => 'Paket eksklusif berisi 6 varian kripik dalam kemasan hampers, cocok untuk hadiah instansi atau rombongan.',
                'harga' => 95000,
                'stok' => 15,
                'label_rasa' => 'Favorit',
                'unggulan' => false,
            ],
        ];

        foreach ($produks as $p) {
            Produk::create($p);
        }
    }
}
