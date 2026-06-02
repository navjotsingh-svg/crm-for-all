<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserLoginCredentialsMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $plainPassword,
        public string $loginUrl,
        public ?string $companyName = null,
        public string $roleLabel = 'User',
    ) {}

    public function envelope(): Envelope
    {
        $app = config('app.name', 'Real Estate CRM');

        return new Envelope(
            subject: "Your {$app} login details",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.user-login-credentials',
        );
    }
}
