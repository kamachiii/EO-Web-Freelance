<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Service;
use App\Support\InquiryWhatsApp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InquiryWhatsAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_includes_inquiry_details(): void
    {
        $service = Service::create([
            'name' => 'Outbound Fun Games & Team Building',
            'slug' => 'outbound-fun-games-team-building',
            'excerpt' => 'Ringkasan.',
            'is_active' => true,
        ]);

        $inquiry = Inquiry::create([
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'email' => 'andi@example.com',
            'service_id' => $service->id,
            'message' => 'Kami ingin outbound team building untuk 60 peserta di Bogor.',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $message = InquiryWhatsApp::message($inquiry);

        $this->assertStringContainsString('Halo MR Global Events & Solutions, saya Andi Saputra.', $message);
        $this->assertStringContainsString('WhatsApp: 0812 3456 7890', $message);
        $this->assertStringContainsString('Layanan: Outbound Fun Games & Team Building', $message);
        $this->assertStringContainsString('Email: andi@example.com', $message);
        $this->assertStringContainsString("Pesan:\nKami ingin outbound team building untuk 60 peserta di Bogor.", $message);
    }

    public function test_message_omits_empty_optional_fields_and_normalizes_name(): void
    {
        $inquiry = Inquiry::create([
            'name' => "  Andi\n   Saputra  ",
            'whatsapp' => '0812 3456 7890',
            'message' => 'Kami ingin konsultasi acara kantor.',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $message = InquiryWhatsApp::message($inquiry);

        $this->assertStringContainsString('saya Andi Saputra.', $message);
        $this->assertStringNotContainsString('Layanan:', $message);
        $this->assertStringNotContainsString('Email:', $message);
    }

    public function test_url_uses_configured_number_and_encodes_the_message(): void
    {
        $inquiry = Inquiry::create([
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'message' => 'Kami ingin konsultasi acara kantor.',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $url = InquiryWhatsApp::url($inquiry);

        $this->assertStringStartsWith('https://wa.me/6285771239861?text=', $url);

        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $this->assertSame(InquiryWhatsApp::message($inquiry), $query['text']);
    }
}
