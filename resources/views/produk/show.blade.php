@extends('layouts.app')

@section('title', $produk->nama_produk . ' — ' . config('torakur.nama_toko'))
@section('meta_description', Str::limit(strip_tags($produk->deskripsi), 150))

@section('content')

<div class="wrap">
  <div class="breadcrumb">
    <a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('produk.index') }}">Produk</a> / {{ $produk->nama_produk }}
  </div>
</div>

<section style="padding-top:10px;">
  <div class="wrap detail-grid">

    {{-- ===== GALERI FOTO ===== --}}
    <div>
      <img class="detail-img" src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
    </div>

    {{-- ===== INFO PRODUK ===== --}}
    <div>
      @if ($produk->label_rasa)
        <span class="badge-stok">{{ strtoupper($produk->label_rasa) }}</span>
      @endif
      @if ($produk->stok <= 0)
        <span class="badge-stok badge-habis">STOK HABIS</span>
      @endif
      <h1 class="detail-title">{{ $produk->nama_produk }}</h1>
      <div class="detail-rating">
        {{ str_repeat('★', round($produk->rating_rata)) }}{{ str_repeat('☆', 5 - round($produk->rating_rata)) }}
        <span style="color:#6b5b43;font-size:13px;">({{ $produk->testimonis->count() }} ulasan)</span>
      </div>
      <div class="detail-price">{{ $produk->harga_format }}</div>
      <p style="color:#4a3d2c;font-size:15px;line-height:1.7;">{{ $produk->deskripsi }}</p>

      @if ($produk->stok > 0)
        <form id="form-pesan">
          <label style="font-weight:600;font-size:14px;color:var(--forest);">Jumlah</label>
          <div class="qty-box">
            <button type="button" onclick="ubahJumlah(-1)">−</button>
            <input type="number" id="jumlah" value="1" min="1" max="{{ $produk->stok }}">
            <button type="button" onclick="ubahJumlah(1)">+</button>
            <span style="font-size:13px;color:#6b5b43;">Stok tersedia: {{ $produk->stok }}</span>
          </div>
          <div class="hero-ctas">
            <a id="btn-wa" class="btn-solid" href="{{ $waLink }}" target="_blank" rel="noopener">Pesan via WhatsApp</a>
            <a class="btn-ghost" href="{{ route('produk.index') }}">Lihat Produk Lain</a>
          </div>
        </form>
      @else
        <div class="alert alert-error" style="margin-top:20px;">Maaf, stok produk ini sedang habis. Silakan hubungi kami untuk info ketersediaan berikutnya.</div>
        <a class="btn-ghost" href="{{ route('produk.index') }}">Lihat Produk Lain</a>
      @endif
    </div>
  </div>
</section>

{{-- ===== CARA PESAN + INFO TOKO ===== --}}
<section class="about" style="margin-top:30px;">
  <div class="wrap" style="display:grid;grid-template-columns:1.6fr 1fr;gap:48px;">
    <div>
      <div class="section-head" style="margin-bottom:16px;">
        <div class="eyebrow" style="color:var(--forest);">Cara Pemesanan</div>
        <h2 style="color:var(--forest);font-size:26px;">Tiga langkah, kripik sampai di rumah</h2>
      </div>
      <ul class="steps">
        <li><div class="num">1</div><div><div class="t">Pilih jumlah produk</div><div class="d">Atur jumlah pesanan menggunakan tombol +/- di atas sesuai kebutuhan Anda.</div></div></li>
        <li><div class="num">2</div><div><div class="t">Kirim pesan via WhatsApp</div><div class="d">Klik tombol "Pesan via WhatsApp" — pesan otomatis berisi nama & jumlah produk akan terisi.</div></div></li>
        <li><div class="num">3</div><div><div class="t">Konfirmasi & bayar</div><div class="d">Admin kami akan mengonfirmasi total harga dan ongkos kirim, lalu memproses pesanan Anda.</div></div></li>
      </ul>
    </div>
    <div class="info-card">
      <h3>Info Toko</h3>
      <div class="info-row"><div class="k">Nama</div><div>{{ config('torakur.nama_toko') }}</div></div>
      <div class="info-row"><div class="k">Alamat</div><div>{{ config('torakur.alamat') }}</div></div>
      <div class="info-row"><div class="k">Jam Buka</div><div>{{ config('torakur.jam_buka') }}</div></div>
      <div class="info-row"><div class="k">WhatsApp</div><div>{{ config('torakur.whatsapp_number') }}</div></div>
    </div>
  </div>
</section>

{{-- ===== TESTIMONI PRODUK INI ===== --}}
@if ($produk->testimonis->isNotEmpty())
<section id="testimoni">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Ulasan Produk Ini</div>
      <h2>Kata pembeli tentang {{ $produk->nama_produk }}</h2>
    </div>
    <div class="testi-grid">
      @foreach ($produk->testimonis->take(3) as $t)
        <div class="testi-card">
          <div class="stars">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div>
          <p>"{{ $t->komentar }}"</p>
          <div class="who">— {{ $t->nama }}</div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- ===== PRODUK LAIN ===== --}}
@if ($produkLain->isNotEmpty())
<section style="background:var(--paper);border-top:1px solid var(--line);">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Rekomendasi</div>
      <h2>Produk lain dalam kategori yang sama</h2>
    </div>
    <div class="prod-grid" style="grid-template-columns:repeat(3,1fr);">
      @foreach ($produkLain as $p)
        <div class="prod-card">
          <img class="thumb" src="{{ $p->gambar_url }}" alt="{{ $p->nama_produk }}">
          <h3>{{ $p->nama_produk }}</h3>
          <div class="price-row">
            <span class="price">{{ $p->harga_format }}</span>
            <a href="{{ route('produk.show', $p) }}" class="btn-sm forest">Lihat</a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
@endif

@push('scripts')
<script>
  function ubahJumlah(delta) {
    const input = document.getElementById('jumlah');
    let val = parseInt(input.value || '1') + delta;
    const max = parseInt(input.max || '999');
    if (val < 1) val = 1;
    if (val > max) val = max;
    input.value = val;
    perbaruiLinkWa();
  }

  function perbaruiLinkWa() {
    const jumlah = document.getElementById('jumlah').value;
    const btn = document.getElementById('btn-wa');
    if (!btn) return;
    const url = new URL(btn.href);
    const teks = decodeURIComponent(url.search.replace('?text=', ''));
    const teksBaru = teks.replace(/\(\d+x/, '(' + jumlah + 'x');
    btn.href = url.origin + url.pathname + '?text=' + encodeURIComponent(teksBaru);
  }

  document.getElementById('jumlah')?.addEventListener('input', perbaruiLinkWa);
</script>
@endpush

@endsection
