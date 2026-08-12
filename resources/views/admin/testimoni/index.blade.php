@extends('layouts.admin')

@section('title', 'Moderasi Testimoni')

@section('content')

<div class="card">
  <p style="color:#666;font-size:13.5px;margin-bottom:16px;">Testimoni yang berstatus <strong>Tampil</strong> akan muncul di halaman Beranda dan halaman Detail Produk terkait. Gunakan tombol untuk menyembunyikan testimoni yang tidak sesuai.</p>

  <table>
    <thead>
      <tr><th>Tanggal</th><th>Nama</th><th>Produk</th><th>Rating</th><th>Komentar</th><th>Status</th><th></th></tr>
    </thead>
    <tbody>
      @forelse ($testimonis as $t)
        <tr>
          <td>{{ $t->tanggal->format('d M Y') }}</td>
          <td>{{ $t->nama }}</td>
          <td>{{ $t->produk->nama_produk ?? '-' }}</td>
          <td>{{ str_repeat('★', $t->rating) }}</td>
          <td style="max-width:280px;">{{ Str::limit($t->komentar, 90) }}</td>
          <td>
            @if ($t->tampilkan)
              <span class="badge badge-green">Tampil</span>
            @else
              <span class="badge badge-red">Disembunyikan</span>
            @endif
          </td>
          <td style="white-space:nowrap;">
            <form action="{{ route('admin.testimoni.toggle', $t) }}" method="POST" style="display:inline;">
              @csrf @method('PATCH')
              <button type="submit" class="btn btn-outline btn-sm">{{ $t->tampilkan ? 'Sembunyikan' : 'Tampilkan' }}</button>
            </form>
            <form action="{{ route('admin.testimoni.destroy', $t) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus testimoni ini?');">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-chili btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="7">Belum ada testimoni.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:18px;">{{ $testimonis->links() }}</div>
</div>

@endsection
