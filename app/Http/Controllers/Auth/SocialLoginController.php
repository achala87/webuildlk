<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

/**
 * Google and Apple sign-in for the public: pledges, ratings and organizations.
 * Articles are written in the admin panel, and admins must use their password,
 * so nobody reaches the articles through this controller.
 */
class SocialLoginController extends Controller
{
    public const PROVIDERS = ['google' => 'Google', 'apple' => 'Apple'];

    /** Providers whose keys are set; only these get a button. */
    public static function enabled(): array
    {
        return array_filter(self::PROVIDERS, fn ($label, $key) => filled(config("services.$key.client_id"))
            && filled(config($key === 'apple' ? 'services.apple.private_key' : 'services.google.client_secret')), ARRAY_FILTER_USE_BOTH);
    }

    public function redirect(Request $request, string $provider)
    {
        abort_unless(array_key_exists($provider, self::enabled()), 404);
        $language = $request->query('language') === 'si' ? 'si' : 'en';

        // The provider returns people to the main address, so start there too (www keeps separate cookies)
        $home = parse_url(config('app.url'));
        if ($request->getHost() !== ($home['host'] ?? '')) {
            return redirect()->away(rtrim(config('app.url'), '/')."/auth/$provider?language=$language");
        }

        $request->session()->put('social_language', $language);

        return Socialite::driver($provider)->redirect();
    }

    /** Apple answers with a cross-site POST, which arrives without our session cookie. Reload it as a GET. */
    public function appleReturn(Request $request)
    {
        // Apple sends the name only once; keep it out of the address
        if (is_string($request->input('user')) && strlen($request->input('user')) < 2000) {
            Cache::put('apple_name:'.hash('sha256', (string) $request->input('state')), $request->input('user'), 300);
        }

        return redirect()->route('social.callback', ['provider' => 'apple'] + $request->only('code', 'state', 'error'), 303);
    }

    public function callback(Request $request, string $provider)
    {
        abort_unless(array_key_exists($provider, self::enabled()), 404);
        $language = $request->session()->pull('social_language', 'en');
        $label = self::PROVIDERS[$provider];
        $fail = fn (string $message) => redirect()->route('login', $language)->withErrors(['email' => $message]);

        if ($request->filled('error') || ! $request->filled('code')) {
            return $fail("$label sign-in was cancelled. Try again, or use your email and password.");
        }

        if ($provider === 'apple' && $name = Cache::pull('apple_name:'.hash('sha256', (string) $request->input('state')))) {
            $request->merge(['user' => $name]);
        }

        try {
            $person = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            report($e);

            return $fail("$label sign-in didn't complete. Please try again.");
        }

        $email = Str::lower((string) $person->getEmail());
        $verified = filter_var($person->user['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $user = SocialAccount::where('provider', $provider)->where('provider_id', $person->getId())->first()?->user;

        if (! $user) {
            if ($email === '' || ! $verified) {
                return $fail("$label didn't confirm your email address, so we can't use it to sign you in.");
            }

            $existing = User::whereRaw('lower(email) = ?', [$email])->first();
            if ($existing?->is_superuser) {
                return $fail('Please sign in to this account with your email and password.');
            }
            $user = $this->link($existing, $provider, $person, $email);
        }

        if ($user->is_superuser) {
            return $fail('Please sign in to this account with your email and password.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        $to = $request->session()->pull('url.intended');
        if (! $to || preg_match('#/(login|register)([/?]|$)#', $to) || parse_url($to, PHP_URL_HOST) !== $request->getHost()) {
            $to = route('home', $language);
        }

        return redirect()->to($to)->with('success', 'Welcome, '.$user->name.'. You are signed in.');
    }

    private function link(?User $user, string $provider, $person, string $email): User
    {
        return DB::transaction(function () use ($user, $provider, $person, $email) {
            if (! $user) {
                $user = User::create([
                    'name' => Str::limit($person->getName() ?: Str::before($email, '@'), 250, ''),
                    'email' => $email,
                    'password' => Hash::make(Str::random(64)),
                ]);
                $user->forceFill(['email_verified_at' => now()])->save();
            } elseif (! $user->email_verified_at) {
                // Nobody proved they own this address when the account was made, so whoever set the
                // old password may be someone else. The provider has now confirmed the owner.
                $user->forceFill([
                    'password' => Hash::make(Str::random(64)),
                    'remember_token' => Str::random(60),
                    'email_verified_at' => now(),
                ])->save();
            }
            SocialAccount::create(['user_id' => $user->id, 'provider' => $provider, 'provider_id' => $person->getId()]);

            return $user;
        });
    }
}
