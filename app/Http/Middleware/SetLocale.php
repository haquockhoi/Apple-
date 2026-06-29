<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED = ['vi', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', 'vi');

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = 'vi';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
