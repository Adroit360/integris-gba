<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class RenewLicense extends Mailable
{
    use Queueable, SerializesModels;

    public $license;
    
    public function __construct($license)
    {
        $this->license = $license;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('no-reply@ghanabar.org')
            ->view('email.renewlicense')
            ->subject('Solicitors License Renewal')
            ->attach(public_path('certs/'.$this->license->id.'.jpg'), [
                'as' => 'certificate.jpg',
                'mime' => 'image/jpeg'
            ]);
    }
}
