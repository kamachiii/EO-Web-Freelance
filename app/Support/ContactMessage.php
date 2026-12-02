<?php

namespace App\Support;

/**
 * Merangkai isi form Kontak menjadi pesan WhatsApp untuk nomor klien.
 * Tidak ada yang disimpan: pengunjung mengirim pesannya sendiri dari WhatsApp.
 */
final class ContactMessage
{
    /**
     * @param  array{name: string, message: string, service?: ?string, occasion?: ?string, participants?: ?string, event_date?: ?string, location?: ?string}  $data
     */
    public static function message(array $data): string
    {
        $lines = [
            'Halo MR Global Events & Solutions, saya '.self::clean($data['name']).'.',
            'Saya ingin konsultasi dan meminta penawaran.',
        ];

        $details = [
            'Momen' => $data['occasion'] ?? null,
            'Layanan' => $data['service'] ?? null,
            'Perkiraan jumlah peserta' => $data['participants'] ?? null,
            'Perkiraan tanggal acara' => $data['event_date'] ?? null,
            'Lokasi' => $data['location'] ?? null,
        ];

        $details = array_filter($details, filled(...));

        if ($details !== []) {
            $lines[] = '';

            foreach ($details as $label => $value) {
                $lines[] = $label.': '.self::clean($value);
            }
        }

        $lines[] = '';
        $lines[] = 'Kebutuhan:';
        $lines[] = trim($data['message']);

        return implode("\n", $lines);
    }

    /**
     * @param  array{name: string, message: string, service?: ?string, occasion?: ?string, participants?: ?string, event_date?: ?string, location?: ?string}  $data
     */
    public static function url(array $data): string
    {
        return WhatsApp::link(self::message($data));
    }

    private static function clean(string $value): string
    {
        return trim((string) preg_replace('/\s+/', ' ', $value));
    }
}
