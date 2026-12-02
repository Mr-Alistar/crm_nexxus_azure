<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProspectoSeguimiento extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
public function __construct(public $prospecto) {}

public function envelope(): Envelope {
    return new Envelope(
        subject: '¡Tu solicitud fue aceptada! - UT Chetumal 🎓'
    );
}
public function content(): Content {
    return new Content(view: 'emails.seguimiento'); // Crea esta vista sencilla en resources/views/emails/seguimiento.blade.php
}
}
