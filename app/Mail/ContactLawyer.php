<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class ContactLawyer extends Mailable
{
    use Queueable, SerializesModels;

    public $request;
    public $lawyer;
    
    public function __construct($request, $lawyer)
    {
        $this->request = $request;
        $this->lawyer = $lawyer;
    }

    public function build()
    {
        return $this->from('no-reply@ghanabar.org')
            ->view('locator.contact')
            ->subject('New Message from Lawyer Locator');
    }
}