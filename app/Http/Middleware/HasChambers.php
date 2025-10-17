<?php

namespace App\Http\Middleware;

use Closure;

class HasChambers
{
    public function handle($request, Closure $next)
    {
        if (!whichChambers(request()->user()->bar_number)) {
            return redirect()->action('HomeController@index')->with('info', 'You must belong to a Chambers / Legal Department in order to perform this action.');
        }
        return $next($request);
    }
}