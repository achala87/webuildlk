@section('title', 'Register')
<x-guest-layout>
    <x-auth-card>
        <h1>Register</h1>
        <p>Non-validated accounts will be frozen, please enter authentic details</p>
        <!-- Validation Errors -->
        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        @include('partials.social-login')
        <form method="POST" action="{{ route('register', app()->getLocale()) }}" id="register-form" data-check="{{ \App\Http\Middleware\BlockSignupBots::stamp() }}">
            @csrf
            <div class="leave-empty" aria-hidden="true">
                <label for="website">Leave this field empty</label>
                <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="form_check">
            <noscript><p class="alert alert-danger">Please turn on JavaScript to register.</p></noscript>

            <!-- Name -->
            <div>
                <x-label for="name" :value="__('Name')" />

                <x-input id="name"  type="text" name="name" :value="old('name')" required autofocus />
            </div>

            <!-- Email Address -->
            <div>
                <x-label for="email" :value="__('Email')" />

                <x-input id="email"  type="email" name="email" :value="old('email')" required />
            </div>

             <!-- Contact No -->
             <div>
                <x-label for="contact_no" :value="__('Contact Number - Optional')" />

                <x-input id="contact_no"  type="text" name="contact_no" :value="old('contact_no')" />
            </div>

            <!-- Address -->
            <div>
                <x-label for="address" :value="__('Address - Optional')" />

                <x-input id="address"  placeholder="house no, road, suburb, city, post-code, district" type="text" name="address" :value="old('address')" />
            </div>

            <!-- Password -->
            <div>
                <x-label for="password" :value="__('Password')" />

                <x-input id="password" 
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-label for="password_confirmation" :value="__('Confirm Password')" />

                <x-input id="password_confirmation" 
                                type="password"
                                name="password_confirmation" required />
            </div>

            <div class="actions">
                <a href="{{ route('login', app()->getLocale()) }}">
                    {{ __('Already registered?') }}
                </a>

                <x-button>
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
        <p class="note">By continuing, you agree to our <a href="{{ route('terms', app()->getLocale()) }}">terms of service</a> and confirm you have read our <a href="{{ route('privacy', app()->getLocale()) }}">privacy policy</a>.</p>
        @push('scripts')
        <script>
          document.getElementById('register-form').addEventListener('submit', function () {
            this.elements.form_check.value = this.dataset.check;
          });
        </script>
        @endpush
    </x-auth-card>
</x-guest-layout>
