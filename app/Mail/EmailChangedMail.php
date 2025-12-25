<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class EmailChangedMail extends Mailable
{
    public $newEmail;

    public function __construct($newEmail)
    {
        $this->newEmail = $newEmail;
    }

    public function build()
    {
        return $this
            ->subject('📧 Mail Adresiniz Güncellendi')
            ->view('emails.email_changed');
    }
}
