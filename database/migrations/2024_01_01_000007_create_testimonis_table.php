<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonis', function (Blueprint $table) {
            $table->id('id_testimoni');
            $table->foreignId('id_pelanggan')->nullable()->constrained('pelanggans', 'id_pelanggan')->nullOnDelete();
            $table->foreignId('id_produk')->nullable()->constrained('produks', 'id_produk')->nullOnDelete();
            $table->string('nama_tampilan', 100)->nullable(); // dipakai jika id_pelanggan kosong
            $table->tinyInteger('rating')->default(5);
            $table->text('komentar');
            $table->date('tanggal');
            $table->boolean('tampilkan')->default(true); // moderasi admin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonis');
    }
};
