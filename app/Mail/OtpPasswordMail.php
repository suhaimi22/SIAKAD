<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OtpPasswordMail extends Mailable
{
    public function __construct(
        public string $kode,
        public string $nama,
        public int $menit = 10,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode Verifikasi Reset Password SIAKAD');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.otp-password',
            text: 'emails.otp-password-text',
        );
    }
}