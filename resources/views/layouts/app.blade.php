<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('page_description', 'BuildLK is a citizen initiative to sustainably develop a corruption free Sri Lanka')">
    <meta name="keywords" content="@yield('page_keywords')">
    <meta name="author" content="@yield('page_author', 'BuildLK')">
    <meta name="msvalidate.01" content="4BE9A236252D15311B31D1EA103EE632">
    <title>@yield('title', 'BuildLK')</title>
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:site_name" content="BuildLK">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'BuildLK')">
    <meta property="og:description" content="@yield('page_description', 'BuildLK is a citizen initiative to sustainably develop a corruption free Sri Lanka')">
    <meta property="og:image" content="@yield('og_image', asset('webuildlk-logo.png'))">
    <meta name="twitter:card" content="summary">

    <link rel="preload" href="/fonts/stick-no-bills-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/yaldevi-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-NCEW4KDEWZ"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-NCEW4KDEWZ');
    </script>
</head>
<body>
    <a class="skip" href="#content">Skip to content</a>
    @include('layouts.navigation')

    <main id="content">
        @if (session('success'))
            <div class="wrap"><div class="alert alert-success" role="status">{!! session('success') !!}</div></div>
        @endif
        {{ $slot ?? '' }}
    </main>

    <footer class="site-foot">
        <div class="wrap">
            <p class="foot-line">A citizen driven initiative to rebuild Sri Lanka - we waited for 73 years, now it's up to us.</p>
            <nav aria-label="Footer">
                <a href="{{ route('anti-corruption', app()->getLocale()) }}">Make a pledge</a>
                <a href="{{ route('list-organizations', app()->getLocale()) }}">Rate an organization</a>
                <a href="{{ route('about-us', app()->getLocale()) }}">About us</a>
            </nav>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.3/dist/jquery.validate.min.js"></script>
    <script>
      (function () {
        var b = document.querySelector('.nav-toggle'), n = document.getElementById('site-nav');
        b.addEventListener('click', function () {
          b.setAttribute('aria-expanded', n.classList.toggle('open'));
        });
        // Close an open menu when clicking elsewhere or pressing Escape
        function closeMenus(except) {
          document.querySelectorAll('.menu[open]').forEach(function (m) { if (m !== except) m.removeAttribute('open'); });
        }
        document.addEventListener('click', function (e) { closeMenus(e.target.closest('.menu')); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenus(); });
      })();
    </script>
    @stack('scripts')
</body>
</html>
