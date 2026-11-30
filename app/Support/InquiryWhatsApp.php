<?php

namespace App\Support;

use App\Models\Inquiry;

/**
 * Menyusun pesan WhatsApp dari inquiry yang baru dikirim. Dipisah dari
 * controller supaya format pesan bisa diuji dan diubah di satu tempat.
 */
final class InquiryWhatsApp
{
    public static function message(Inquiry $inquiry): string
    {
        $name = trim((string) preg_replace('/\s+/', ' ', $inquiry->name));

        $lines = [
            'Halo MR Global Events & Solutions, saya '.$name.'.',
            'Saya mengisi formulir di website dan ingin konsultasi.',
            '',
            'WhatsApp: '.$inquiry->whatsapp,
        ];

        if ($inquiry->service) {
            $lines[] = 'Layanan: '.$inquiry->service->name;
        }

        if ($inquiry->email) {
            $lines[] = 'Email: '.$inquiry->email;
        }

        $lines[] = '';
        $lines[] = 'Pesan:';
        $lines[] = trim($inquiry->message);

        return implode("\n", $lines);
    }

    public static function url(Inquiry $inquiry): string
    {
        return WhatsApp::link(self::message($inquiry));
    }
}
