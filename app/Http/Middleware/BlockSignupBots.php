<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Stops automated sign-ups without a puzzle or an outside service. The register form has a
 * hidden field that people leave empty, and a signed time stamp that the page's script adds on
 * submit. Bots fill in the first, or skip the second, or send the form faster than anyone types.
 */
class BlockSignupBots
{
    public const MIN_SECONDS = 4;
    public const MAX_SECONDS = 43200;

    public static function stamp(): string
    {
        return Crypt::encryptString('signup|'.now()->timestamp);
    }

    public function handle(Request $request, Closure $next)
    {
        if ($reason = $this->suspicious($request)) {
            Log::info('Sign-up blocked: '.$reason);

            throw ValidationException::withMessages([
                'email' => "We couldn't confirm this sign-up came from a person. Please wait a few seconds and submit the form again.",
            ]);
        }

        return $next($request);
    }

    private function suspicious(Request $request): ?string
    {
        if ($request->filled('website')) {
            return 'hidden field filled in';
        }
        try {
            [$kind, $time] = explode('|', Crypt::decryptString((string) $request->input('form_check')));
        } catch (\Throwable) {
            return 'no valid time stamp';
        }
        $age = now()->timestamp - (int) $time;

        return $kind !== 'signup' || $age < self::MIN_SECONDS ? 'sent too fast' : ($age > self::MAX_SECONDS ? 'form too old' : null);
    }
}
