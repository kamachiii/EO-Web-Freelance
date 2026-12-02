<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Support\InquiryWhatsApp;
use App\Support\WhatsApp;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\RateLimiter;

class StoreInquiryController extends Controller
{
    /**
     * Inquiry baru yang boleh disimpan satu alamat IP dalam satu jendela.
     * Hanya inquiry yang benar-benar tersimpan yang dihitung: salah isi formulir
     * atau klik ganda tidak menghabiskan jatah pengunjung yang sah. Percobaan
     * mentah dibatasi lebih longgar oleh middleware throttle di route.
     */
    private const MAX_SAVED = 5;

    private const WINDOW_SECONDS = 600;

    /**
     * Simpan permintaan dari form Kontak, lalu tampilkan konfirmasi berisi
     * tombol WhatsApp dengan pesan yang sudah terisi. Inquiry disimpan lebih
     * dulu supaya percakapan yang gagal dibuka tidak menghilangkan data
     * (docs/AGENTS.md bagian 11).
     *
     * Redirect langsung ke wa.me tidak dipakai karena kebijakan CSP
     * `form-action` memblokir perpindahan dari submit form ke domain lain.
     */
    public function __invoke(StoreInquiryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['website']);

        // Klik ganda atau kirim ulang dalam dua menit memakai data yang sama
        // tidak membuat inquiry kedua dan tidak mengirim email kedua.
        $inquiry = Inquiry::query()
            ->where('name', $data['name'])
            ->where('whatsapp', $data['whatsapp'])
            ->where('message', $data['message'])
            ->where('created_at', '>=', now()->subMinutes(2))
            ->first()
            ?? $this->store($request, $data);

        $whatsappUrl = WhatsApp::number() !== ''
            ? InquiryWhatsApp::url($inquiry)
            : null;

        return redirect()
            ->to(route('contact').'#formulir')
            ->with('status', $whatsappUrl
                ? 'Pesan Anda sudah kami terima. Tinggal lanjut ke WhatsApp untuk mengirim ringkasan.'
                : 'Pesan Anda sudah kami terima. Kami akan menghubungi Anda melalui kontak yang Anda berikan.')
            ->with('whatsapp_url', $whatsappUrl);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function store(StoreInquiryRequest $request, array $data): Inquiry
    {
        $key = 'inquiry-saved:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_SAVED)) {
            throw new ThrottleRequestsException(
                'Too Many Attempts.',
                headers: ['Retry-After' => RateLimiter::availableIn($key)],
            );
        }

        $inquiry = Inquiry::create([...$data, 'status' => Inquiry::STATUS_NEW]);

        RateLimiter::hit($key, self::WINDOW_SECONDS);

        return $inquiry;
    }
}
