<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ExpertOnly
{
    public function handle(Request $request, Closure $next)
    {
        abort_unless($request->user()?->isExpert(), 403, 'An assigned, eligible language expert account is required.');

        return $next($request);
    }
}
