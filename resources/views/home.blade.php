@extends('layouts.app')

@section('title', config('torakur.nama_toko') . ' — Oleh-Oleh Khas Bandungan, Kabupaten Semarang')

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <div class="eyebrow">Oleh-oleh khas Bandungan sejak 1998</div>
      <h1>Renyahnya kripik <em style="font-style:italic;color:var(--chili);">khas lereng Ungaran</em>, dari dapur rumahan ke meja Anda.</h1>
      <p class="lede">Torakur membuat kripik singkong, tempe, dan aneka camilan tradisional dengan resep turun-temurun — digoreng segar setiap hari di Bandungan, Kabupaten Semarang.</p>
      <div class="hero-ctas">
        <a class="btn-solid" href="https://wa.me/{{ config('torakur.whatsapp_number') }}" target="_blank" rel="noopener">Pesan Sekarang</a>
        <a class="btn-ghost" href="{{ route('produk.index') }}">Lihat Produk</a>
      </div>
      <div class="hero-stats">
        <div><div class="num">25+</div><div class="lbl">Tahun Berkarya</div></div>
        <div><div class="num">{{ \App\Models\Kategori::count() }}</div><div class="lbl">Kategori Produk</div></div>
        <div><div class="num">{{ $statistik['rating_rata'] }}★</div><div class="lbl">Rating Pembeli</div></div>
      </div>
    </div>
    <div class="hero-visual">
      <img src="{{ asset('images/hero-torakur.jpg') }}" alt="Produk kripik Torakur" onerror="this.src='{{ asset('images/placeholder-produk.png') }}'">
    </div>
  </div>
</section>

{{-- ============ TENTANG ============ --}}
<section class="about" id="tentang">
  <div class="wrap about-grid">
    <div>
      <div class="eyebrow" style="color:var(--forest);">Tentang Torakur</div>
      <h2 style="color:var(--forest);font-size:28px;margin-bottom:14px;">Usaha keluarga di jantung Bandungan</h2>
      <p>Torakur berdiri di {{ config('torakur.alamat') }} — jalur utama menuju kawasan wisata Gedong Songo. Setiap hari kami menggoreng singkong dan tempe pilihan dari petani lokal, lalu membumbuinya dengan resep keluarga yang belum berubah sejak generasi pertama.</p>
      <p>Kini, selain melayani pembeli yang datang langsung, kami menerima pesanan lewat WhatsApp dari luar kota.</p>
    </div>
    <div class="about-figs">
      <div class="fig"><div class="n">100%</div><div class="l">Bahan baku singkong & tempe dari petani sekitar Bandungan</div></div>
      <div class="fig"><div class="n">0</div><div class="l">Pengawet buatan — digoreng segar setiap hari</div></div>
      <div class="fig"><div class="n">{{ $statistik['jumlah_ulasan'] }}</div><div class="l">Ulasan pelanggan di website & Google Maps</div></div>
      <div class="fig"><div class="n">08–16</div><div class="l">{{ config('torakur.jam_buka') }}</div></div>
    </div>
  </div>
</section>

{{-- ============ PRODUK UNGGULAN ============ --}}
<section id="produk">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Produk Unggulan</div>
      <h2>Camilan yang menemani perjalanan pulang Anda</h2>
      <p>Dikemas rapi dalam kemasan food-grade, siap dibawa bepergian jauh tanpa mudah remuk.</p>
    </div>
    <div class="prod-grid">
      @forelse ($produkUnggulan as $produk)
        <div class="prod-card">
          <img class="thumb" src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}">
          @if ($produk->label_rasa)
            <span class="badge">{{ strtoupper($produk->label_rasa) }}</span>
          @endif
          <h3>{{ $produk->nama_produk }}</h3>
          <div class="price-row">
            <span class="price">{{ $produk->harga_format }}</span>
            <a href="{{ route('produk.show', $produk) }}" class="btn-sm forest">Lihat</a>
          </div>
        </div>
      @empty
        <p style="color:#6b5b43;">Produk unggulan belum tersedia. Silakan tambahkan melalui panel admin.</p>
      @endforelse
    </div>
    <div style="text-align:center;margin-top:32px;">
      <a href="{{ route('produk.index') }}" class="btn-ghost">Lihat Semua Produk</a>
    </div>
  </div>
</section>

{{-- ============ KENAPA TORAKUR ============ --}}
<section class="why" id="kenapa">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Kenapa Torakur</div>
      <h2>Bukan sekadar kripik, tapi cerita Bandungan</h2>
    </div>
    <div class="why-grid">
      <div class="why-card">
        <div class="num">01</div>
        <h3>Bahan lokal, digoreng harian</h3>
        <p>Singkong dan tempe dipasok langsung dari petani sekitar Bandungan, diolah setiap pagi agar selalu renyah saat sampai ke tangan Anda.</p>
      </div>
      <div class="why-card">
        <div class="num">02</div>
        <h3>Resep keluarga, konsisten rasanya</h3>
        <p>Bumbu racikan sendiri yang dijaga takarannya sejak 1998, sehingga rasa yang Anda kenal tidak pernah berubah.</p>
      </div>
      <div class="why-card">
        <div class="num">03</div>
        <h3>Lokasi strategis jalur wisata</h3>
        <p>Berada di jalur utama menuju Gedong Songo, mudah disinggahi wisatawan sebelum atau sesudah berkeliling Bandungan.</p>
      </div>
    </div>
  </div>
</section>

{{-- ============ TESTIMONI ============ --}}
<section id="testimoni">
  <div class="wrap">
    <div class="section-head">
      <div class="eyebrow">Kata Pelanggan</div>
      <h2>Ulasan asli dari pembeli</h2>
    </div>
    <div class="testi-grid">
      @forelse ($testimonis as $t)
        <div class="testi-card">
          <div class="stars">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div>
          <p>"{{ $t->komentar }}"</p>
          <div class="who">— {{ $t->nama }}{{ $t->produk ? ', pembeli ' . $t->produk->nama_produk : '' }}</div>
        </div>
      @empty
        <p style="color:#6b5b43;">Belum ada testimoni yang ditampilkan.</p>
      @endforelse
    </div>
  </div>
</section>

{{-- ============ CTA PENUTUP ============ --}}
<section style="background:var(--paper);border-top:1px solid var(--line);">
  <div class="wrap" style="text-align:center;padding:20px 0;">
    <h2 style="color:var(--forest);font-size:26px;margin-bottom:12px;">Siap memesan oleh-oleh khas Bandungan?</h2>
    <p style="color:#4a3d2c;margin-bottom:24px;">Chat langsung admin kami, atau jelajahi katalog lengkap produk Torakur.</p>
    <a class="btn-solid" href="https://wa.me/{{ config('torakur.whatsapp_number') }}" target="_blank" rel="noopener">Pesan via WhatsApp</a>
    <a class="btn-ghost" style="margin-left:12px;" href="{{ route('produk.index') }}">Lihat Katalog</a>
  </div>
</section>

@endsection
