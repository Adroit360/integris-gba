<?php

namespace App\Http\Middleware;

use Closure;

class PaidDues
{
    public function handle($request, Closure $next)
    {
        if(!inGoodStanding()) {
            return goHome('error', 'Sorry, You can only progress after paying your dues.');
        }
        return $next($request);
    }
}