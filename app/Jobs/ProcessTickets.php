<?php

namespace App\Jobs;

use App\Mail\SendTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ProcessTickets implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $lawyer;

    public function __construct($lawyer)
    {
        $this->lawyer = $lawyer;
    }
    
    public function handle()
    {
        $lawyer = $this->lawyer;
        Mail::to($lawyer->email)->send(new SendTicket($this->lawyer));
    }
}