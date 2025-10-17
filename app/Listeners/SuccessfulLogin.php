<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SuccessfulLogin
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  Login  $event
     * @return void
     */
    public function handle(Login $event)
    {
        foreach (request()->user()->headChambers() ?? [] as $ch) {
            $exp_date = $ch->exp_date;
            if ($exp_date && $exp_date->lessThan(now()->addMonth()) ?? null) {
                return goHome('info', "Your Chambers/Legal Departments Expiring Soon.");
            }
        }
    }
}
