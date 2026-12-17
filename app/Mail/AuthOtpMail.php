<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AuthOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $code,
        public string $name,
    ) {}

    public function build()
    {
        return $this->subject('Your verification code')
            ->view('emails.auth-otp')
            ->with([
                'code' => $this->code,
                'name' => $this->name,
            ]);
    }
}
