<?php

namespace Tests\Feature;

use App\Mail\InquiryReceived;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class InquiryNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /**
     * @return array<string, int|string|null>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'email' => 'andi@example.com',
            'service_id' => Service::first()->id,
            'message' => 'Kami ingin outbound team building untuk 60 peserta di Bogor.',
            'website' => '',
        ], $overrides);
    }

    public function test_notification_is_sent_when_recipient_is_configured(): void
    {
        Mail::fake();
        config(['site.inquiry_notification_email' => 'admin@example.test']);

        $this->post('/kontak', $this->validPayload())
            ->assertRedirect(route('contact').'#formulir');

        Mail::assertSent(InquiryReceived::class, function (InquiryReceived $mail): bool {
            return $mail->hasTo('admin@example.test')
                && $mail->hasReplyTo('andi@example.com')
                && $mail->inquiry->name === 'Andi Saputra';
        });
    }

    public function test_a_failing_mailer_does_not_cancel_the_inquiry(): void
    {
        config(['site.inquiry_notification_email' => 'admin@example.test']);
        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('SMTP tidak bisa dihubungi'));

        $this->post('/kontak', $this->validPayload())
            ->assertRedirect(route('contact').'#formulir');

        $this->assertDatabaseHas('inquiries', ['name' => 'Andi Saputra']);
    }

    public function test_notification_links_to_the_inquiry_in_the_admin_panel(): void
    {
        Mail::fake();
        config(['site.inquiry_notification_email' => 'admin@example.test']);

        $this->post('/kontak', $this->validPayload());

        Mail::assertSent(InquiryReceived::class, function (InquiryReceived $mail): bool {
            return str_contains($mail->render(), '/admin/inquiries/'.$mail->inquiry->getKey());
        });
    }

    public function test_notification_is_not_sent_without_recipient(): void
    {
        Mail::fake();
        config(['site.inquiry_notification_email' => null]);

        $this->post('/kontak', $this->validPayload())
            ->assertRedirect(route('contact').'#formulir');

        Mail::assertNothingSent();
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_notification_renders_inquiry_details(): void
    {
        Mail::fake();
        config(['site.inquiry_notification_email' => 'admin@example.test']);

        $this->post('/kontak', $this->validPayload());

        Mail::assertSent(InquiryReceived::class, function (InquiryReceived $mail): bool {
            $html = $mail->render();

            return str_contains($html, 'Andi Saputra')
                && str_contains($html, '0812 3456 7890')
                && str_contains($html, 'Kami ingin outbound team building untuk 60 peserta di Bogor.');
        });
    }
}
