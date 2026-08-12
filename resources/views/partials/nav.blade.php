<header class="nav">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="logo"><span class="mark">T</span>{{ config('torakur.nama_toko') }}</a>
    <nav class="links">
      <a href="{{ route('home') }}#tentang">Tentang</a>
      <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a>
      <a href="{{ route('home') }}#kenapa">Kenapa Kami</a>
      <a href="{{ route('home') }}#testimoni">Testimoni</a>
    </nav>
    <a class="btn-order" href="https://wa.me/{{ config('torakur.whatsapp_number') }}" target="_blank" rel="noopener">Pesan via WhatsApp →</a>
  </div>
</header>
