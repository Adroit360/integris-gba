<?php

namespace App\Http\Middleware;

use Closure;

class SeniorLawyer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (date('Y') - $request->user()->age() < 7) {
            return goHome('error', 'You should have been called at least 7 years to the bar to perform this action');
        }
        return $next($request);
    }
}
