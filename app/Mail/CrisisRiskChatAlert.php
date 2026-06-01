<?php

namespace App\Mail;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CrisisRiskChatAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $student,
        public ChatMessage $message,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Urgent SolidCare chat safety alert'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.crisis-risk-chat-alert'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
