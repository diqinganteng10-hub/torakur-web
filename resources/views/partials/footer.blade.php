<footer class="site-footer">
  <div class="wrap footer-grid">
    <div>
      <div class="footer-brand">{{ config('torakur.nama_toko') }}</div>
      <div class="footer-note">Kripik & oleh-oleh khas Bandungan, Kabupaten Semarang, sejak 1998.</div>
    </div>
    <div class="footer-links">
      <div class="col">
        <h4>Jelajahi</h4>
        <a href="{{ route('home') }}#tentang">Tentang</a>
        <a href="{{ route('produk.index') }}">Produk</a>
        <a href="{{ route('home') }}#kenapa">Kenapa Kami</a>
      </div>
      <div class="col">
        <h4>Kontak</h4>
        <a href="https://wa.me/{{ config('torakur.whatsapp_number') }}" target="_blank" rel="noopener">WhatsApp</a>
        <a href="#">{{ config('torakur.alamat') }}</a>
        <a href="{{ route('home') }}#testimoni">Testimoni</a>
      </div>
    </div>
  </div>
  <div class="copyright">&copy; {{ date('Y') }} {{ config('torakur.nama_toko') }} — Dibangun dengan Laravel untuk keperluan magang Web Development.</div>
</footer>
