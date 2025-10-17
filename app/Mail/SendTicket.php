<?php

namespace App\Mail;

use PDF;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendTicket extends Mailable
{
    use Queueable, SerializesModels;

    public $lawyer;

    public function __construct($lawyer)
    {
        $this->lawyer = $lawyer;
    }

    public function build()
    {
        $user = $this->lawyer;
        $conf = getCurrentConf();
        $conf_pay = getPaidConference();
        $pdf = PDF::loadView('conf.ticket', compact('conf', 'user'));
        $filename = 'public/' . $conf_pay->id . '.pdf';
        Storage::put($filename, $pdf->output());

        return $this->from('no-reply@ghanabar.org')
            ->view('conf.send_ticket')
            ->subject($conf->title)
            ->attach(storage_path().'/app/'.$filename, [
                'as' => 'ticket.pdf',
                'mime' => 'application/pdf'
            ]);
    }
}