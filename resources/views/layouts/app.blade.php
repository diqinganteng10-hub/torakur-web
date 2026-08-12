<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title', config('torakur.nama_toko') . ' — Oleh-Oleh Khas Bandungan')</title>
<meta name="description" content="@yield('meta_description', 'Torakur — kripik dan camilan khas Bandungan, Kabupaten Semarang. Renyah, gurih, dan siap dipesan lewat WhatsApp.')">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
</head>
<body>

@include('partials.nav')

<main>
    @if (session('success'))
        <div class="wrap" style="padding-top:20px;">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="wrap" style="padding-top:20px;">
            <div class="alert alert-error">{{ session('error') }}</div>
        </div>
    @endif

    @yield('content')
</main>

@include('partials.footer')

@stack('scripts')
</body>
</html>
