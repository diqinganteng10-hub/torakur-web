@extends('layouts.app')

@section('title', 'Katalog Produk — ' . config('torakur.nama_toko'))

@section('content')

<div class="page-header">
  <div class="wrap">
    <h1>Katalog Produk {{ config('torakur.nama_toko') }}</h1>
  </div>
</div>

<section style="padding-top:36px;">
  <div class="wrap katalog-layout">

    {{-- ===== FILTER SIDEBAR ===== --}}
    <aside class="filter-box">
      <h4>Filter Kategori</h4>
      <a href="{{ route('produk.index', request()->except('kategori', 'page')) }}"
         class="{{ request('kategori') ? '' : 'active' }}">Semua Produk</a>
      @foreach ($kategoris as $kategori)
        <a href="{{ route('produk.index', array_merge(request()->except('page'), ['kategori' => $kategori->id_kategori])) }}"
           class="{{ (string) request('kategori') === (string) $kategori->id_kategori ? 'active' : '' }}">
          {{ $kategori->nama_kategori }}
        </a>
      @endforeach

      <h4 style="margin-top:24px;">Urutkan</h4>
      <form method="GET" action="{{ route('produk.index') }}">
        @if (request('kategori'))
          <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif
        <select name="urutkan" onchange="this.form.submit()">
          <option value="">Nama A–Z</option>
          <option value="termurah" @selected(request('urutkan') === 'termurah')>Termurah - Termahal</option>
          <option value="termahal" @selected(request('urutkan') === 'termahal')>Termahal - Termurah</option>
          <option value="terbaru" @selected(request('urutkan') === 'terbaru')>Terbaru</option>
        </select>
      </form>
    </aside>

    {{-- ===== GRID PRODUK ===== --}}
    <div>
      @if ($produks->isEmpty())
        <div class="empty-state">
          <p>Belum ada produk pada kategori ini. Silakan pilih kategori lain.</p>
        </div>
      @else
        <div class="katalog-grid">
          @foreach ($produks as $produk)
            <div class="prod-card">
              <img class="thumb" src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
              @if ($produk->label_rasa)
                <span class="badge">{{ strtoupper($produk->label_rasa) }}</span>
              @endif
              <h3>{{ $produk->nama_produk }}</h3>
              <p class="desc">{{ Str::limit($produk->deskripsi, 70) }}</p>
              <div class="price-row">
                <span class="price">{{ $produk->harga_format }}</span>
                <a href="{{ route('produk.show', $produk) }}" class="btn-sm chili">Lihat Detail</a>
              </div>
            </div>
          @endforeach
        </div>

        <div class="pagination-wrap">
          {{ $produks->links() }}
        </div>
      @endif
    </div>

  </div>
</section>

@endsection
