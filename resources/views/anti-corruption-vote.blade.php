@section('title', 'Vote for corruption free politicians')
@section('page_description', 'Vote for corruption free politicians in Sri Lanka, reject corruption and stand together. As Sri Lankan citizens we must force corruption out of parliament even if it means rejecting the traditional political parties and politicians. Pledge with us to do your duty to stand for justice and meritocracy.')
@section('page_keywords', 'Vote for corruption free politicians, Fight corruption in Sri Lanka, Citizens united for a corruption free Sri Lanka')
<x-app-layout>
    <header class="page-head">
        <div class="wrap">
            <h1>Let us reform and rebuild the nation together.</h1>
            <p class="lead">We need one more person to join us... you.</p>
        </div>
    </header>
    <div class="wrap narrow">
        @if (session('sucessrating'))
            <div class="alert alert-success" role="status">{{ session('sucessrating') }}</div>
        @endif
        @if (session('failrating'))
            <div class="alert alert-danger" role="alert">{{ session('failrating') }}</div>
        @endif
        <x-auth-validation-errors :errors="$errors" />

        <form action="{{ route('make-pledge', app()->getLocale()) }}" method="post">
            @csrf
            @foreach ($pledges as $pledge)
                <div class="pledge">
                    <label>
                        <input type="checkbox" name="pledge[]" value="{{ $pledge->pledge_id }}">
                        <span><strong>{{ $pledge->pledge }}</strong><small>{{ $pledge->hash_tags }}</small></span>
                    </label>
                    <details>
                        <summary>Learn more</summary>
                        {{-- Older descriptions hold a Blade tag as plain text; turn it into the real address --}}
                        <div class="prose">{!! str_replace("{" . "{route('centralized-cities-environment')}" . "}", route('centralized-cities-environment', app()->getLocale()), $pledge->description) !!}</div>
                    </details>
                </div>
            @endforeach
            <div class="actions">
                <x-button>Make my pledge</x-button>
                @guest
                    <span>You need to <a href="{{ route('login', app()->getLocale()) }}">log in</a> or <a href="{{ route('register', app()->getLocale()) }}">register</a> first.</span>
                @endguest
            </div>
        </form>
    </div>
</x-app-layout>
