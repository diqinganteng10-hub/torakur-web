<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    public function index()
    {
        $testimonis = Testimoni::with(['pelanggan', 'produk'])->latest('tanggal')->paginate(10);

        return view('admin.testimoni.index', compact('testimonis'));
    }

    public function toggle(Testimoni $testimoni)
    {
        $testimoni->update(['tampilkan' => ! $testimoni->tampilkan]);

        return back()->with('success', 'Status tampil testimoni berhasil diubah.');
    }

    public function destroy(Testimoni $testimoni)
    {
        $testimoni->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
