<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $contactMessage)
    {
    }

    public function envelope(): Envelope
    {
        
        $fromAddress = (string) config('mail.from.address', 'noreply@localhost');
        $fromName = (string) config('mail.from.name', 'Website');

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            replyTo: [new Address($this->contactMessage->email, $this->contactMessage->nama)],
            subject: '[Pesan Masuk] ' . ucfirst($this->contactMessage->subjek) . ' – ' . $this->contactMessage->nama,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message',
        );
    }
}
