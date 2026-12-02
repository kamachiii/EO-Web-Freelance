<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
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

    public function test_double_submit_stores_a_single_inquiry(): void
    {
        $first = $this->post('/kontak', $this->validPayload());
        $second = $this->post('/kontak', $this->validPayload());

        $this->assertSame(1, Inquiry::count());
        $second->assertRedirect(route('contact').'#formulir');
        $this->assertNotNull($first->getSession()->get('whatsapp_url'));
        $this->assertNotNull($second->getSession()->get('whatsapp_url'));
    }

    public function test_the_same_message_after_two_minutes_is_stored_again(): void
    {
        $this->post('/kontak', $this->validPayload());

        $this->travel(3)->minutes();

        $this->post('/kontak', $this->validPayload());

        $this->assertSame(2, Inquiry::count());
    }

    public function test_form_disables_its_submit_button_after_the_first_submit(): void
    {
        $this->get('/kontak')->assertSee('data-submit-once', false);
    }

    public function test_valid_inquiry_is_stored_and_shows_whatsapp_confirmation(): void
    {
        $service = Service::first();

        $response = $this->post('/kontak', $this->validPayload());

        $response->assertRedirect(route('contact').'#formulir');
        $response->assertSessionHas('status');

        $whatsappUrl = (string) $response->getSession()->get('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/6285771239861?text=', $whatsappUrl);

        parse_str((string) parse_url($whatsappUrl, PHP_URL_QUERY), $query);

        $this->assertStringContainsString('Andi Saputra', $query['text']);
        $this->assertStringContainsString('Layanan: '.$service->name, $query['text']);
        $this->assertStringContainsString('Email: andi@example.com', $query['text']);
        $this->assertStringContainsString('Kami ingin outbound team building untuk 60 peserta di Bogor.', $query['text']);

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Andi Saputra',
            'whatsapp' => '0812 3456 7890',
            'email' => 'andi@example.com',
            'status' => Inquiry::STATUS_NEW,
        ]);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Pesan Anda diterima')
            ->assertSee('Buka WhatsApp')
            ->assertSee('Pesan WhatsApp sudah terisi otomatis.')
            ->assertDontSee('name="message"', false);
    }

    public function test_inquiry_without_optional_fields_is_stored(): void
    {
        $response = $this->post('/kontak', $this->validPayload([
            'email' => null,
            'service_id' => null,
        ]));

        $response->assertRedirect(route('contact').'#formulir');

        $whatsappUrl = (string) $response->getSession()->get('whatsapp_url');
        parse_str((string) parse_url($whatsappUrl, PHP_URL_QUERY), $query);

        $this->assertStringNotContainsString('Email:', $query['text']);
        $this->assertStringNotContainsString('Layanan:', $query['text']);
        $this->assertDatabaseCount('inquiries', 1);

        $inquiry = Inquiry::first();
        $this->assertNull($inquiry->email);
        $this->assertNull($inquiry->service_id);
    }

    public function test_email_is_normalized_to_lowercase(): void
    {
        $this->post('/kontak', $this->validPayload([
            'email' => 'QA@Example.COM',
        ]))
            ->assertRedirect(route('contact').'#formulir')
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('inquiries', [
            'email' => 'qa@example.com',
        ]);
    }

    public function test_form_falls_back_to_the_contact_page_when_whatsapp_number_is_missing(): void
    {
        config(['site.whatsapp.number' => '']);

        $response = $this->post('/kontak', $this->validPayload());

        $response->assertRedirect(route('contact').'#formulir')
            ->assertSessionHas('status')
            ->assertSessionMissing('whatsapp_url');
        $this->assertDatabaseCount('inquiries', 1);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Pesan Anda diterima')
            ->assertSee('Kirim email');
    }

    public function test_a_filled_honeypot_explains_what_to_do_instead_of_an_empty_error_list(): void
    {
        $this->followingRedirects()
            ->from(route('contact'))
            ->post('/kontak', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSee('1 isian perlu diperbaiki')
            ->assertSee('Muat ulang halaman lalu coba lagi');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_filled_honeypot_rejects_submission(): void
    {
        $response = $this->post('/kontak', $this->validPayload([
            'website' => 'http://spam.example',
        ]));

        $response->assertSessionHasErrors('website');
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_validation_errors_are_shown_in_indonesian(): void
    {
        $invalid = [
            'name' => '',
            'whatsapp' => 'bukan nomor',
            'message' => 'pendek',
        ];

        $this->from(route('contact'))
            ->post('/kontak', $invalid)
            ->assertSessionHasErrors(['name', 'whatsapp', 'message']);

        // Pengunjung mengirim form dari halaman kontak, jadi validasi gagal
        // mengembalikan mereka ke halaman itu dengan pesan error.
        $this->from(route('contact'))
            ->followingRedirects()
            ->post('/kontak', $invalid)
            ->assertSee('Nama wajib diisi.')
            ->assertSee('Nomor WhatsApp hanya boleh berisi angka, spasi, tanda hubung, dan tanda kurung.')
            ->assertSee('Pesan terlalu pendek; ceritakan singkat jenis acara Anda.')
            ->assertSee('isian perlu diperbaiki');
    }

    public function test_old_input_is_preserved_after_validation_error(): void
    {
        $this->from(route('contact'))
            ->followingRedirects()
            ->post('/kontak', [
                'name' => 'Budi',
                'whatsapp' => 'salah',
                'message' => 'pesan yang cukup panjang untuk lolos validasi.',
            ])
            ->assertSee('value="Budi"', false)
            ->assertSee('pesan yang cukup panjang untuk lolos validasi.');
    }

    public function test_failed_validation_does_not_use_up_the_allowance(): void
    {
        foreach (range(1, 8) as $attempt) {
            $this->post('/kontak', $this->validPayload(['message' => 'pendek']))
                ->assertSessionHasErrors('message');
        }

        foreach (range(1, 5) as $i) {
            $this->post('/kontak', $this->validPayload(['name' => 'Pengirim '.$i]))
                ->assertRedirect(route('contact').'#formulir');
        }

        $this->assertDatabaseCount('inquiries', 5);
    }

    public function test_a_double_submit_does_not_use_up_the_allowance(): void
    {
        foreach (range(1, 4) as $i) {
            $this->post('/kontak', $this->validPayload());
        }

        $this->assertDatabaseCount('inquiries', 1);

        foreach (range(1, 4) as $i) {
            $this->post('/kontak', $this->validPayload(['name' => 'Pengirim '.$i]))
                ->assertRedirect(route('contact').'#formulir');
        }

        $this->assertDatabaseCount('inquiries', 5);
    }

    public function test_too_many_submissions_are_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/kontak', $this->validPayload(['name' => 'Pengirim '.$i]));
        }

        $this->assertDatabaseCount('inquiries', 5);

        $this->post('/kontak', $this->validPayload(['name' => 'Keenam']))
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan')
            ->assertSee('<title>Terlalu banyak percobaan | MR Global Events &amp; Solutions</title>', false);

        $this->assertDatabaseCount('inquiries', 5);
    }
}
