<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['pt_BR', 'en'];

    /** The user's explicit choice wins over the browser preference. */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');

        app()->setLocale(in_array($locale, self::SUPPORTED, true)
            ? $locale
            : $request->getPreferredLanguage(self::SUPPORTED));

        return $next($request);
    }
}
