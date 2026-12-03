<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetLanguage
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only routes inside the {language} group carry a language code;
        // other routes (e.g. /admin) keep the default app locale.
        if ($language = $request->route('language')) {
            \App::setLocale($language);
        }

        return $next($request);
    }
}
