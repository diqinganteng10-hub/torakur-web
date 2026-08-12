@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="stat-grid">
  <div class="stat-card">
    <div class="num">{{ $stat['total_produk'] }}</div>
    <div class="lbl">Total Produk</div>
  </div>
  <div class="stat-card" style="border-top-color:var(--chili);">
    <div class="num">{{ $stat['produk_habis'] }}</div>
    <div class="lbl">Produk Stok Habis</div>
  </div>
  <div class="stat-card" style="border-top-color:var(--forest);">
    <div class="num">{{ $stat['total_kategori'] }}</div>
    <div class="lbl">Kategori Produk</div>
  </div>
  <div class="stat-card" style="border-top-color:#7a5b0d;">
    <div class="num">{{ $stat['total_testimoni'] }}</div>
    <div class="lbl">Testimoni ({{ $stat['testimoni_menunggu'] }} belum tampil)</div>
  </div>
</div>

<div class="card">
  <h3 style="color:var(--forest);margin-bottom:14px;">Produk Terbaru</h3>
  <table>
    <thead>
      <tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr>
    </thead>
    <tbody>
      @forelse ($produkTerbaru as $p)
        <tr>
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
          <td><a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-outline btn-sm">Kelola</a></td>
        </tr>
      @empty
        <tr><td colspan="5">Belum ada produk.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="card">
  <h3 style="color:var(--forest);margin-bottom:10px;">Langkah Cepat</h3>
  <a href="{{ route('admin.produk.create') }}" class="btn btn-forest">+ Tambah Produk</a>
  <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline">Kelola Kategori</a>
  <a href="{{ route('admin.testimoni.index') }}" class="btn btn-outline">Moderasi Testimoni</a>
</div>

@endsection
