@csrf
@if (isset($produk)) @method('PUT') @endif

<div class="card" style="max-width:640px;">
  <div class="form-group">
    <label>Nama Produk</label>
    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required>
    @error('nama_produk')<div class="field-error">{{ $message }}</div>@enderror
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Kategori</label>
      <select name="id_kategori" required>
        <option value="">— Pilih Kategori —</option>
        @foreach ($kategoris as $k)
          <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $produk->id_kategori ?? '') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
        @endforeach
      </select>
      @error('id_kategori')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <label>Label Rasa (contoh: Gurih / Pedas / Manis)</label>
      <input type="text" name="label_rasa" value="{{ old('label_rasa', $produk->label_rasa ?? '') }}">
    </div>
  </div>

  <div class="form-row">
    <div class="form-group">
      <label>Harga (Rp)</label>
      <input type="number" name="harga" min="0" step="500" value="{{ old('harga', $produk->harga ?? '') }}" required>
      @error('harga')<div class="field-error">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
      <label>Stok</label>
      <input type="number" name="stok" min="0" value="{{ old('stok', $produk->stok ?? 0) }}" required>
      @error('stok')<div class="field-error">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="form-group">
    <label>Deskripsi</label>
    <textarea name="deskripsi">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
  </div>

  <div class="form-group">
    <label>Foto Produk {{ isset($produk) && $produk->gambar ? '(kosongkan jika tidak ingin mengganti)' : '' }}</label>
    <input type="file" name="gambar" accept="image/*">
    @if (isset($produk) && $produk->gambar)
      <img src="{{ $produk->gambar_url }}" style="width:80px;height:80px;object-fit:cover;border-radius:6px;margin-top:8px;">
    @endif
    @error('gambar')<div class="field-error">{{ $message }}</div>@enderror
  </div>

  <div class="form-group form-check">
    <input type="checkbox" name="unggulan" id="unggulan" value="1" @checked(old('unggulan', $produk->unggulan ?? false))>
    <label for="unggulan" style="margin:0;">Tampilkan sebagai Produk Unggulan di Beranda</label>
  </div>

  <button type="submit" class="btn btn-forest">{{ isset($produk) ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
  <a href="{{ route('admin.produk.index') }}" class="btn btn-outline">Batal</a>
</div>
