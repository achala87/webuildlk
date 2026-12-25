@section('title', 'Login')
<x-guest-layout>
    <x-auth-card>
        <h1>Login</h1>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
        
        @if (session('loginmessage'))
            <div class="alert alert-success">
                {{ session('loginmessage') }}
            </div>
       @endif
       
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />
        <p>
            <a href="{{ route('register', app()->getLocale()) }}">Register</a> to rate organizations, make pledges and much more.</p>
        @include('partials.social-login')
        <form method="POST" action="{{ route('login', app()->getLocale()) }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email"  type="email" name="email" :value="old('email')" required autofocus />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" :value="__('Password')" />

                <x-input id="password" 
                                type="password"
                                name="password"
                                required autocomplete="current-password" />
            </div>

            <!-- Remember Me -->
            <div class="check">
                <label for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    <span>{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="actions">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request', app()->getLocale()) }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-button>
                    {{ __('Login') }}
                </x-button>
            </div>
        </form>
        <p class="note">By continuing, you agree to our <a href="{{ route('terms', app()->getLocale()) }}">terms of service</a> and confirm you have read our <a href="{{ route('privacy', app()->getLocale()) }}">privacy policy</a>.</p>
    </x-auth-card>
</x-guest-layout>
