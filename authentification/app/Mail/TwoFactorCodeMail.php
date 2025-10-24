<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;

    /**
     * Crée une nouvelle instance de message.
     */
    public function __construct(string $code)
    {
        $this->code = $code;
    }

    /**
     * Obtient l'enveloppe du message.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Votre Code de Vérification 2FA',
        );
    }

    /**
     * Obtient la définition du contenu du message.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.two-factor-code',
            with: [
                'code' => $this->code,
            ],
        );
    }
}
