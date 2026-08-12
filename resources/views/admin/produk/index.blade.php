@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
    <form method="GET" style="display:flex;gap:8px;">
      <input type="text" name="cari" placeholder="Cari nama produk..." value="{{ request('cari') }}" style="padding:8px 12px;border:1px solid #E2E2DC;border-radius:5px;font-size:13.5px;min-width:220px;">
      <button type="submit" class="btn btn-outline btn-sm">Cari</button>
    </form>
    <a href="{{ route('admin.produk.create') }}" class="btn btn-forest">+ Tambah Produk</a>
  </div>

  <table>
    <thead>
      <tr><th>Foto</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Unggulan</th><th></th></tr>
    </thead>
    <tbody>
      @forelse ($produks as $p)
        <tr>
          <td><img class="table-img" src="{{ $p->gambar_url }}" alt=""></td>
          <td>{{ $p->nama_produk }}</td>
          <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
          <td>{{ $p->harga_format }}</td>
          <td>
            @if ($p->stok > 0)
              <span class="badge badge-green">{{ $p->stok }} pcs</span>
            @else
              <span class="badge badge-red">Habis</span>
            @endif
          </td>
          <td>{!! $p->unggulan ? '<span class="badge badge-gold">Ya</span>' : '-' !!}</td>
          <td style="white-space:nowrap;">
            <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-outline btn-sm">Edit</a>
            <form action="{{ route('admin.produk.destroy', $p) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus produk {{ $p->nama_produk }}?');">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-chili btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7">Belum ada produk. Silakan tambahkan produk baru.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:18px;">{{ $produks->links() }}</div>
</div>

@endsection
