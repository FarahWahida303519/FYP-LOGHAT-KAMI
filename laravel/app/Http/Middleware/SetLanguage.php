<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLanguage
{
    public function handle(Request $request, Closure $next): Response
    {
        $choice = $request->isMethod('get') && ! $request->is('api/*') ? $request->query('lang') : null;
        $selected = in_array($choice, ['en', 'ms'], true);
        $language = $selected ? $choice : $request->cookie('loghat_language');
        App::setLocale($language === 'ms' ? 'ms' : 'en');

        $response = $next($request);
        if ($selected) {
            $response->headers->setCookie(cookie()->forever('loghat_language', $language));
        }

        return $response;
    }
}
