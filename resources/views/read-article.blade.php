@section('title', $article->title)
@section('page_description', $article->seo_description)
@section('page_keywords', $article->seo_keywords)
@section('page_author', $article->user->name ?? 'BuildLK')
@section('og_type', 'article')
@section('og_image', $article->image ? asset('storage/'.$article->image) : asset('webuildlk-logo.png'))
@php $loc = app()->getLocale(); @endphp
<x-app-layout>
    <article class="story" itemscope itemtype="http://schema.org/Article">
        <header class="wrap read">
            <h1 itemprop="headline">{{ $article->title }}</h1>
            <p class="meta">
                <span itemprop="author">{{ $article->user->name ?? 'BuildLK' }}</span>,
                <time itemprop="datePublished" datetime="{{ $article->created_at->toDateString() }}">{{ $article->created_at->format('j F Y') }}</time>
                @foreach (array_filter($categories ?? []) as $cat)
                    <a href="{{ route('article_search', [$loc, $cat]) }}">{{ $cat }}</a>
                @endforeach
            </p>
            @if ($article->seo_description)
                <p class="lead">{!! nl2br(e($article->seo_description)) !!}</p>
            @endif
        </header>
        @if ($article->image)
            <div class="wrap"><img class="hero" src="/storage/{{ $article->image }}" alt=""></div>
        @endif
        <div class="wrap read prose" itemprop="articleBody">{!! $article->acontent !!}</div>
    </article>

    <nav class="wrap read around" aria-label="More articles">
        @if ($previous)
            <a href="{{ route('read-article', [$loc, $previous->slug]) }}"><small>Previous</small>{{ $previous->title }}</a>
        @endif
        @if ($next)
            <a class="next" href="{{ route('read-article', [$loc, $next->slug]) }}"><small>Next</small>{{ $next->title }}</a>
        @endif
    </nav>
</x-app-layout>
