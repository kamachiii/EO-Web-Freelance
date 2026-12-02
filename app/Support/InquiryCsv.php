<?php

namespace App\Support;

use App\Models\Inquiry;
use Generator;

/**
 * Menyusun baris CSV inquiry. Dipisah dari aksi Filament supaya bisa diuji
 * tanpa Livewire dan supaya aturan keamanan CSV hanya ada di satu tempat.
 */
final class InquiryCsv
{
    public const HEADER = [
        'ID',
        'Nama',
        'WhatsApp',
        'Email',
        'Layanan',
        'Pesan',
        'Status',
        'Masuk',
    ];

    public static function filename(): string
    {
        return 'inquiry-'.now()->format('Y-m-d_His').'.csv';
    }

    /**
     * @param  iterable<int, Inquiry>  $inquiries
     * @return Generator<int, array<int, int|string|null>>
     */
    public static function rows(iterable $inquiries): Generator
    {
        yield self::HEADER;

        foreach ($inquiries as $inquiry) {
            yield [
                $inquiry->getKey(),
                self::safe($inquiry->name),
                self::phone($inquiry->whatsapp),
                self::safe($inquiry->email),
                self::safe($inquiry->service?->name),
                self::safe($inquiry->message),
                self::safe(Inquiry::STATUSES[$inquiry->status] ?? $inquiry->status),
                $inquiry->created_at?->format('Y-m-d H:i:s'),
            ];
        }
    }

    /**
     * Nomor WhatsApp ditulis dalam format wa.me (62812...), hanya angka.
     * Nomor berawalan "+" tidak bisa diberi apostrof tanpa merusak angkanya
     * di spreadsheet, dan deretan angka murni tidak bisa dibaca sebagai formula.
     * Isian yang tidak berisi angka tetap lewat sanitasi biasa.
     */
    private static function phone(?string $value): string
    {
        $number = PhoneNumber::forWhatsApp($value);

        return $number !== '' ? $number : self::safe($value);
    }

    /**
     * Cegah CSV formula injection. Nilai yang diawali =, +, -, atau @ diberi
     * apostrof agar tidak dieksekusi spreadsheet.
     */
    private static function safe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}
