<?php

namespace App\Http\Middleware;

use Closure;
use App\PupilApprover;

class GlcApprover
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
        if (PupilApprover::where('bar_number', $request->user()->bar_number)->doesntExist()) {
            return goHome('error', 'You have not been authorized to perform this action');
        }
        return $next($request);
    }
}
