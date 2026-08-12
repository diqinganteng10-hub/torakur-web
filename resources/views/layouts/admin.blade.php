<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', 'Admin') — {{ config('torakur.nama_toko') }}</title>
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="admin-shell">

  <aside class="admin-sidebar">
    <div class="brand">TORAKUR <span>Admin</span></div>
    <nav>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
      <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">📦 Produk</a>
      <a href="{{ route('admin.kategori.index') }}" class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">🏷️ Kategori</a>
      <a href="{{ route('admin.testimoni.index') }}" class="{{ request()->routeIs('admin.testimoni.*') ? 'active' : '' }}">💬 Testimoni</a>
      <a href="{{ route('home') }}" target="_blank">🌐 Lihat Website</a>
    </nav>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit">Keluar</button>
    </form>
  </aside>

  <main class="admin-main">
    <div class="admin-topbar">
      <h1>@yield('title', 'Dashboard')</h1>
      <div class="user">Masuk sebagai <strong>{{ session('admin_username') }}</strong></div>
    </div>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
  </main>

</div>
</body>
</html>
