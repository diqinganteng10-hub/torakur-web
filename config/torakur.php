<?php

return [

    /*
    |--------------------------------------------------------------------
    | Pengaturan Toko Torakur
    |--------------------------------------------------------------------
    | Nilai-nilai ini diambil dari file .env agar mudah diubah tanpa
    | menyentuh kode program. Digunakan di seluruh halaman (nav, footer,
    | halaman detail produk, tombol pemesanan WhatsApp, dsb).
    */

    'nama_toko' => env('TOKO_NAMA', 'Torakur'),

    'alamat' => env('TOKO_ALAMAT', 'Jl. Pangeran Diponegoro Km 1,7 No.51, Tangaran, Kenteng, Bandungan, Kabupaten Semarang'),

    'jam_buka' => env('TOKO_JAM_BUKA', '08.00 - 16.00 WIB (Setiap Hari)'),

    'whatsapp_number' => env('WHATSAPP_NUMBER', '6281234567890'),

];
