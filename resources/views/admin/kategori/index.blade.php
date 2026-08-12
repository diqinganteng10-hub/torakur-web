@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')

<div class="card" style="max-width:480px;">
  <h3 style="color:var(--forest);margin-bottom:14px;">Tambah Kategori Baru</h3>
  <form method="POST" action="{{ route('admin.kategori.store') }}" style="display:flex;gap:10px;">
    @csrf
    <input type="text" name="nama_kategori" placeholder="Nama kategori, misal: Kripik Nangka" required style="flex-grow:1;padding:9px 12px;border:1px solid #E2E2DC;border-radius:5px;">
    <button type="submit" class="btn btn-forest">Tambah</button>
  </form>
  @error('nama_kategori')<div class="field-error">{{ $message }}</div>@enderror
</div>

<div class="card">
  <h3 style="color:var(--forest);margin-bottom:14px;">Daftar Kategori</h3>
  <table>
    <thead><tr><th>Nama Kategori</th><th>Jumlah Produk</th><th></th></tr></thead>
    <tbody>
      @forelse ($kategoris as $k)
        <tr>
          <td>
            <form method="POST" action="{{ route('admin.kategori.update', $k) }}" style="display:flex;gap:8px;align-items:center;">
              @csrf @method('PUT')
              <input type="text" name="nama_kategori" value="{{ $k->nama_kategori }}" style="padding:6px 10px;border:1px solid #E2E2DC;border-radius:5px;">
              <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
            </form>
          </td>
          <td>{{ $k->produks_count }} produk</td>
          <td>
            <form method="POST" action="{{ route('admin.kategori.destroy', $k) }}" onsubmit="return confirm('Hapus kategori {{ $k->nama_kategori }}?');">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-chili btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="3">Belum ada kategori.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
