<?php

namespace App\Mail;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Notifikasi internal saat ada inquiry baru dari form Kontak.
 * Penerima diatur lewat INQUIRY_NOTIFICATION_EMAIL; kosong berarti nonaktif.
 */
class InquiryReceived extends Mailable
{
    use Queueable;

    public function __construct(public Inquiry $inquiry) {}

    public function envelope(): Envelope
    {
        $name = trim((string) preg_replace('/\s+/', ' ', $this->inquiry->name));

        return new Envelope(
            subject: 'Inquiry baru: '.$name,
            replyTo: $this->inquiry->email ? [$this->inquiry->email] : [],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.inquiry-received',
            with: [
                'inquiry' => $this->inquiry->loadMissing('service'),
                'adminUrl' => InquiryResource::getUrl('view', ['record' => $this->inquiry]),
            ],
        );
    }
}
