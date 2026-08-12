<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimoni extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_testimoni';

    protected $fillable = [
        'id_pelanggan',
        'id_produk',
        'nama_tampilan',
        'rating',
        'komentar',
        'tanggal',
        'tampilkan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tampilkan' => 'boolean',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    /** Nama yang tampil di kartu testimoni: dari pelanggan terdaftar, atau nama_tampilan */
    public function getNamaAttribute(): string
    {
        return $this->pelanggan->nama ?? $this->nama_tampilan ?? 'Pelanggan Torakur';
    }
}
