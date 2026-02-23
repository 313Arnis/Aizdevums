<?php

namespace App\Mail;

use App\Models\Aizdevums;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AtgadinajumaVestule extends Mailable
{
    use Queueable, SerializesModels;

    // Definējam mainīgo, kas būs pieejams e-pasta skatā
    public $aizdevums;

    /**
     * Izveidojam jaunu vēstules instanci.
     */
    public function __construct(Aizdevums $aizdevums)
    {
        $this->aizdevums = $aizdevums;
    }

    /**
     * Iestatām e-pasta tematu un sūtītāju (pēc izvēles).
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Draudzīgs atgādinājums: ' . $this->aizdevums->prieksmets,
        );
    }

    /**
     * Norādām uz Blade failu, kurā ir e-pasta teksts.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.atgadinajums', // Pārliecinies, ka šāds fails eksistē!
        );
    }

    public function attachments(): array
    {
        return [];
    }
}