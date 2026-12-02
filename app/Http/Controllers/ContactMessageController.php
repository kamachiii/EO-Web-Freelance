<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\SeasonalSegment;
use App\Models\Service;
use App\Support\ContactMessage;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;

class ContactMessageController extends Controller
{
    /**
     * Rangkai isi form menjadi link WhatsApp, lalu kembali ke halaman Kontak.
     * Halaman itu langsung membuka WhatsApp dan menampilkan tombol cadangan.
     * Tidak ada data yang disimpan.
     *
     * Redirect langsung ke wa.me tidak dipakai karena kebijakan CSP
     * `form-action` memblokir perpindahan dari submit form ke domain lain.
     */
    public function __invoke(ContactMessageRequest $request): RedirectResponse
    {
        if (WhatsApp::number() === '') {
            return back()->withInput()->withErrors([
                'message' => 'Chat WhatsApp belum tersedia. Silakan hubungi kami lewat email.',
            ]);
        }

        $data = $request->safe()->except(['website', 'service_id', 'season']);

        $data['service'] = $request->filled('service_id')
            ? Service::query()->whereKey($request->integer('service_id'))->value('name')
            : null;

        $data['occasion'] = $request->filled('season')
            ? SeasonalSegment::query()->whereKey($request->integer('season'))->value('label')
            : null;

        return redirect()
            ->to(route('contact').'#formulir')
            ->with('whatsapp_url', ContactMessage::url($data));
    }
}
