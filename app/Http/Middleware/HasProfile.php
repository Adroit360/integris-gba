<?php

namespace App\Http\Middleware;

use Closure;

class HasProfile
{
    public function handle($request, Closure $next)
    {
        if (!request()->user()->p_region) {
            return redirect()->action('ProfileController@edit')->with('info', 'You are required to first update your profile');
        }
        return $next($request);
    }
}