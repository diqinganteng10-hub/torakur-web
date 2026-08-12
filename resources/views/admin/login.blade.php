<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — {{ config('torakur.nama_toko') }}</title>
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="login-shell">
  <div class="login-card">
    <h1>Login Admin</h1>
    <p class="sub">Panel pengelola website {{ config('torakur.nama_toko') }}</p>

    @if (session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
      @csrf
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" value="{{ old('username') }}" autofocus required>
        @error('username')<div class="field-error">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn btn-forest">Masuk</button>
    </form>

    <p style="margin-top:18px;font-size:12px;color:#999;">Akun demo bawaan: <strong>admin</strong> / <strong>torakur123</strong> — segera ganti setelah login pertama.</p>
    <p style="margin-top:10px;"><a href="{{ route('home') }}" style="color:var(--forest);font-size:13px;">← Kembali ke website</a></p>
  </div>
</div>
</body>
</html>
