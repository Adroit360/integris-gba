<?php

namespace App\Http\Middleware;

use Closure;

class GoodLawyer
{
    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if (!isGoodLawyer($user->bar_number)) {
            return goHome('error', 'Sorry, you cannot perform this action at this time. Please contact the General Legal Council');
        }
        return $next($request);
    }
}
