<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecordatorioRevisionesPendientes extends Mailable
{
    use Queueable, SerializesModels;

    public $totalPendientes;

    public function __construct($totalPendientes)
    {
        $this->totalPendientes = $totalPendientes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recordatorio: Solicitudes Pendientes por Revisar',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.recordatorio',
        );
    }
}