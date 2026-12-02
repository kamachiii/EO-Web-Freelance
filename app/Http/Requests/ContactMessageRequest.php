<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    /**
     * Validasi form Kontak. Pesan dalam bahasa Indonesia karena ditampilkan
     * langsung ke pengunjung. Nomor pengirim tidak diminta: WhatsApp sudah
     * mengetahuinya saat pesan dikirim.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'season' => ['nullable', 'integer', 'exists:seasonal_segments,id'],
            'participants' => ['nullable', 'string', 'max:60'],
            'event_date' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:1500'],
            // Honeypot: kolom tersembunyi yang hanya diisi bot.
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama terlalu panjang (maksimal :max karakter).',
            'service_id.exists' => 'Layanan yang dipilih tidak dikenal.',
            'participants.max' => 'Jumlah peserta terlalu panjang (maksimal :max karakter).',
            'event_date.max' => 'Tanggal acara terlalu panjang (maksimal :max karakter).',
            'location.max' => 'Lokasi terlalu panjang (maksimal :max karakter).',
            'message.required' => 'Kebutuhan acara wajib diisi.',
            'message.min' => 'Ceritakan singkat kebutuhan acara Anda (minimal :min karakter).',
            'message.max' => 'Kebutuhan acara terlalu panjang (maksimal :max karakter).',
            'website.prohibited' => 'Pesan tidak dapat dikirim. Muat ulang halaman lalu coba lagi tanpa mengisi kolom tersembunyi.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama',
            'service_id' => 'layanan',
            'participants' => 'jumlah peserta',
            'event_date' => 'tanggal acara',
            'location' => 'lokasi',
            'message' => 'kebutuhan',
            'website' => 'website',
        ];
    }
}
