<?php

namespace App\Http\Middleware;

use Closure;

class AdminPass
{
    public function handle($request, Closure $next)
    {
        if (!$request->user()->role_id) {
            return redirect('/home');
        }

        $roles = array_except(func_get_args(), [0,1]);

        if ($roles && !in_array($request->user()->role_id, $roles)) {
            return redirect('home');
        }

        return $next($request);
    }
}
