<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KhoiPhucMatKhauMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly User $user,
        public readonly string $urlDatLai,
        public readonly int $hanPhut = 60,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Khôi phục mật khẩu tài khoản ClassQuiz',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.khoi-phuc-mat-khau',
            text: 'emails.khoi-phuc-mat-khau-text',
        );
    }
}
