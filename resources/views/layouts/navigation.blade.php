@php
    $loc = app()->getLocale();
    $links = [
        'list-organizations' => 'Rate Organization',
        'anti-corruption' => 'I Pledge',
        'value-added-economy' => 'Economy',
        'centralized-cities-environment' => 'Environment',
        'articles' => 'Articles',
        'national-timeline-srilanka' => 'Timeline',
        'about-us' => 'About',
    ];
    $current = Route::currentRouteName();
    if (in_array($current, ['read-article', 'article_search'])) $current = 'articles';
    if (in_array($current, ['rate-organization', 'add-organization', 'edit-organization', 'view-organization-rating-review'])) $current = 'list-organizations';

    // Same page in another language: swap the first part of the address
    $segments = request()->segments();
    $inLanguage = function ($to) use ($segments) {
        if (! in_array($segments[0] ?? '', ['en', 'si'])) return route('home', $to);
        return url(implode('/', array_merge([$to], array_map('rawurlencode', array_slice($segments, 1)))));
    };
@endphp
<header class="site-head">
    <div class="wrap">
        <a class="brand" href="{{ route('home', $loc) }}"><img src="/buildlk-mark.png" width="34" height="60" alt="BuildLK home"></a>
        <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">Menu</button>
        <div id="site-nav" class="site-nav">
            <nav aria-label="Main">
                @foreach ($links as $name => $label)
                    <a href="{{ route($name, $loc) }}" @if ($current === $name) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <div class="tools">
                <span class="langs">
                    <a href="{{ $inLanguage('en') }}" lang="en" @if ($loc === 'en') aria-current="true" @endif>English</a>
                    <a href="{{ $inLanguage('si') }}" lang="si" @if ($loc === 'si') aria-current="true" @endif>සිංහල</a>
                </span>
                @auth
                    <details class="menu">
                        <summary>{{ Auth::user()->name }}</summary>
                        <div>
                            <span>{{ Auth::user()->email }}</span>
                            <form action="{{ route('logout', $loc) }}" method="POST">@csrf<button type="submit">{{ __('Logout') }}</button></form>
                        </div>
                    </details>
                @else
                    <a href="{{ route('login', $loc) }}">Login</a>
                    <a class="btn-main small" href="{{ route('register', $loc) }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</header>
