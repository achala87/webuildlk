@section('title', 'Articles')
@section('page_description', 'Citizen patriot gathering to develop a corruption free and sustainable sri lanka. This page lists articles written by buildlk contributors.')
@section('page_keywords', 'sri lanka, corruption free, fight corruption sri lanka, new political vision for sri lanka')
@php
    $loc = app()->getLocale();
    $term = request('search_term');
    $category = request()->route('search');
    $filtered = filled($term) || filled($category);
@endphp
<x-app-layout>
    <header class="page-head">
        <div class="wrap">
            <h1>United for Sri Lanka</h1>
            <p class="lead">Professionals and academia share tangible activities and processes to develop a peaceful, prosperous, healthy, sustainably developed and vibrant nation free of corruption we proudly call Sri Lanka.</p>
        </div>
    </header>
    <div class="wrap">
        <div class="filters">
            <form action="{{ route('article_search', $loc) }}" method="GET" role="search">
                <input class="form-control" type="search" name="search_term" value="{{ $term }}" placeholder="Search the articles" aria-label="Search the articles">
                <button class="btn-main" type="submit">Search</button>
            </form>
            <nav aria-label="Categories">
                <a href="{{ route('articles', $loc) }}" @if (! $filtered) aria-current="true" @endif>All</a>
                @foreach ($categories ?? [] as $cat)
                    <a href="{{ route('article_search', [$loc, $cat]) }}" @if ($category === $cat) aria-current="true" @endif>{{ $cat }}</a>
                @endforeach
            </nav>
        </div>

        @if ($filtered)
            <p class="note">{{ $articles->count() }} {{ Str::plural('article', $articles->count()) }} {{ filled($term) ? 'matching "'.$term.'"' : 'in '.$category }}</p>
        @endif

        <div class="articles {{ $filtered ? '' : 'with-lead' }}">
            @forelse ($articles as $article)
                <article>
                    <img src="{{ $article->image ? '/storage/'.$article->image : '/webuildlk-logo.png' }}" alt="" loading="lazy">
                    <div>
                        <h2><a href="{{ route('read-article', [$loc, $article->slug]) }}">{{ $article->title }}</a></h2>
                        <p class="meta">{{ $article->user->name ?? 'BuildLK' }}, {{ $article->created_at->format('j F Y') }}</p>
                        @if ($article->seo_description)
                            <p>{{ $article->seo_description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p>Nothing found. Try another word, or <a href="{{ route('articles', $loc) }}">see all articles</a>.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
