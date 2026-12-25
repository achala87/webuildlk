@php $providers = \App\Http\Controllers\Auth\SocialLoginController::enabled(); @endphp
@if ($providers)
    <div class="social">
        @foreach ($providers as $key => $label)
            <a class="social-{{ $key }}" href="{{ route('social.redirect', ['provider' => $key, 'language' => app()->getLocale()]) }}" rel="nofollow">
                <img src="/signin-{{ $key }}.svg" alt="" width="20" height="20">Continue with {{ $label }}
            </a>
        @endforeach
        <p>or use your email</p>
    </div>
@endif
