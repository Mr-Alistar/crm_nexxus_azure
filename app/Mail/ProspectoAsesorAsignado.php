<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProspectoAsesorAsignado extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public $prospecto) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Un asesor dará seguimiento a tu solicitud - UT Chetumal'
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.asesor-asignado');
    }
}
