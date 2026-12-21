<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') | Admin Bulih Bali</title>
    <link rel="icon" href="{{ asset('images/balibulih-logo2.webp') }}">
    <link rel="stylesheet" href="{{ asset('css/penyu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="{{ asset('js/admin.js') }}" defer></script>
    <script src="{{ asset('js/image-fallback.js') }}" defer></script>
</head>
<body class="admin-page">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <header class="admin-header">
        <div class="container admin-header__inner">
            <a class="wordmark" href="{{ route('admin.articles.index') }}"><img class="brand-logo" src="{{ asset('images/balibulih-logo.webp') }}" width="1500" height="1500" alt="Bulih Bali" loading="eager"></a>
            @auth('admin')
                <nav aria-label="Navigasi admin">
                    <a href="{{ route('admin.articles.index') }}" @if(request()->routeIs('admin.articles.*')) aria-current="page" @endif>Artikel</a>
                    <a href="{{ route('admin.analytics') }}" @if(request()->routeIs('admin.analytics')) aria-current="page" @endif>Analisis klik</a>
                    <a href="{{ route('home', ['locale' => 'en']) }}" target="_blank" rel="noopener noreferrer">Lihat website</a>
                    <form action="{{ route('admin.logout') }}" method="post">@csrf<button class="admin-link" type="submit">Keluar</button></form>
                </nav>
            @endauth
        </div>
    </header>
    <main id="main-content" class="container admin-main" tabindex="-1">
        @if(session('status'))<p class="admin-feedback" role="status">{{ session('status') }}</p>@endif
        @if($errors->any())
            <div class="admin-feedback" role="alert" tabindex="-1" data-admin-errors>
                <h2>Periksa formulir</h2>
                <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="container admin-footer"><p>Bulih Bali · Pengelolaan artikel</p></footer>
</body>
</html>

