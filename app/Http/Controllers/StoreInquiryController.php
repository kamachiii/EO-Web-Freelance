<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Models\Inquiry;
use App\Support\InquiryWhatsApp;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;

class StoreInquiryController extends Controller
{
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
        $inquiry = Inquiry::create([
            ...$request->safe()->except(['website']),
            'status' => Inquiry::STATUS_NEW,
        ]);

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
}
