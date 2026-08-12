<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'label_rasa',
        'unggulan',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'unggulan' => 'boolean',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailPesanans(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }

    public function testimonis(): HasMany
    {
        return $this->hasMany(Testimoni::class, 'id_produk', 'id_produk');
    }

    /** Format harga ke Rupiah, contoh: Rp 18.000 */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format((float) $this->harga, 0, ',', '.');
    }

    /** URL gambar produk, fallback ke placeholder jika belum diunggah */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('storage/produk/' . $this->gambar))) {
            return asset('storage/produk/' . $this->gambar);
        }

        return asset('images/placeholder-produk.png');
    }

    /** Rata-rata rating dari testimoni yang tampil */
    public function getRatingRataAttribute(): float
    {
        $avg = $this->testimonis()->where('tampilkan', true)->avg('rating');

        return $avg ? round($avg, 1) : 5.0;
    }
}
