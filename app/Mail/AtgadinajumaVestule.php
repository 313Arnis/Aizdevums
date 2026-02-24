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

   
    public $aizdevums;

   
    public function __construct(Aizdevums $aizdevums)
    {
        $this->aizdevums = $aizdevums;
    }

    
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Draudzīgs atgādinājums: ' . $this->aizdevums->prieksmets,
        );
    }

   
    public function content(): Content
    {
        return new Content(
            view: 'emails.atgadinajums',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}