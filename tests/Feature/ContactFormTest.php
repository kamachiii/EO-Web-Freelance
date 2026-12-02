<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Support\ContactMessage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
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
            'service_id' => Service::first()->id,
            'participants' => 'sekitar 60 orang',
            'event_date' => 'akhir Maret 2027',
            'location' => 'Puncak, Bogor',
            'message' => 'Kami ingin outbound team building untuk karyawan kantor.',
            'website' => '',
        ], $overrides);
    }

    /**
     * @return array<string, string>
     */
    private function parsedText(string $whatsappUrl): array
    {
        parse_str((string) parse_url($whatsappUrl, PHP_URL_QUERY), $query);

        return $query;
    }

    public function test_the_form_is_turned_into_a_whatsapp_message_and_nothing_is_stored(): void
    {
        $service = Service::first();

        $response = $this->post('/kontak', $this->validPayload());

        $response->assertRedirect(route('contact').'#formulir');

        $whatsappUrl = (string) $response->getSession()->get('whatsapp_url');
        $this->assertStringStartsWith('https://wa.me/6285771239861?text=', $whatsappUrl);

        $text = $this->parsedText($whatsappUrl)['text'];

        $this->assertStringContainsString('saya Andi Saputra.', $text);
        $this->assertStringContainsString('Layanan: '.$service->name, $text);
        $this->assertStringContainsString('Perkiraan jumlah peserta: sekitar 60 orang', $text);
        $this->assertStringContainsString('Perkiraan tanggal acara: akhir Maret 2027', $text);
        $this->assertStringContainsString('Lokasi: Puncak, Bogor', $text);
        $this->assertStringContainsString('Kami ingin outbound team building untuk karyawan kantor.', $text);

        $this->assertFalse(Schema::hasTable('inquiries'), 'Form kontak tidak boleh menyimpan data.');
    }

    public function test_the_contact_page_opens_whatsapp_automatically_after_sending(): void
    {
        $response = $this->post('/kontak', $this->validPayload());
        $whatsappUrl = (string) $response->getSession()->get('whatsapp_url');

        $page = $this->withSession(['whatsapp_url' => $whatsappUrl])->get('/kontak');

        $page->assertOk()
            ->assertSee('<meta http-equiv="refresh" content="0;url='.e($whatsappUrl).'">', false)
            ->assertSee('Membuka WhatsApp')
            ->assertSee('Buka WhatsApp')
            ->assertDontSee('name="message"', false);

        // Setelah dibuka sekali, halaman kembali menampilkan formulir.
        $this->get('/kontak')
            ->assertDontSee('http-equiv="refresh"', false)
            ->assertSee('name="message"', false);
    }

    public function test_optional_fields_are_left_out_of_the_message(): void
    {
        $response = $this->post('/kontak', $this->validPayload([
            'service_id' => null,
            'participants' => null,
            'event_date' => null,
            'location' => null,
        ]));

        $response->assertRedirect(route('contact').'#formulir');

        $text = $this->parsedText((string) $response->getSession()->get('whatsapp_url'))['text'];

        $this->assertStringNotContainsString('Layanan:', $text);
        $this->assertStringNotContainsString('Perkiraan jumlah peserta:', $text);
        $this->assertStringNotContainsString('Perkiraan tanggal acara:', $text);
        $this->assertStringNotContainsString('Lokasi:', $text);
        $this->assertStringContainsString('Kebutuhan:', $text);
    }

    public function test_message_layout_matches_the_chat_format(): void
    {
        $text = ContactMessage::message([
            'name' => "  Budi \n Santoso ",
            'message' => "  Gathering kantor.\nSekitar 40 orang.  ",
            'service' => 'Outbound',
        ]);

        $this->assertSame(
            "Halo MR Global Events & Solutions, saya Budi Santoso.\n"
            ."Saya ingin konsultasi dan meminta penawaran.\n"
            ."\n"
            ."Layanan: Outbound\n"
            ."\n"
            ."Kebutuhan:\n"
            ."Gathering kantor.\nSekitar 40 orang.",
            $text,
        );
    }

    public function test_a_message_without_details_has_no_double_blank_lines(): void
    {
        $text = ContactMessage::message(['name' => 'Siti', 'message' => 'Gathering keluarga besar.']);

        $this->assertStringNotContainsString("\n\n\n", $text);
        $this->assertSame(
            "Halo MR Global Events & Solutions, saya Siti.\n"
            ."Saya ingin konsultasi dan meminta penawaran.\n"
            ."\n"
            ."Kebutuhan:\n"
            .'Gathering keluarga besar.',
            $text,
        );
    }

    public function test_no_email_is_sent_and_no_contact_number_is_asked(): void
    {
        Mail::fake();

        $this->post('/kontak', $this->validPayload())->assertSessionHasNoErrors();

        Mail::assertNothingSent();
        Mail::assertNothingQueued();

        $this->get('/kontak')
            ->assertDontSee('name="whatsapp"', false)
            ->assertDontSee('name="email"', false);
    }

    public function test_form_disables_its_submit_button_after_the_first_submit(): void
    {
        $this->get('/kontak')->assertSee('data-submit-once', false);
    }

    public function test_the_form_reports_when_the_whatsapp_number_is_missing(): void
    {
        config(['site.whatsapp.number' => '']);

        $this->from(route('contact'))
            ->post('/kontak', $this->validPayload())
            ->assertSessionHasErrors('message')
            ->assertSessionMissing('whatsapp_url');
    }

    public function test_a_filled_honeypot_explains_what_to_do_instead_of_an_empty_error_list(): void
    {
        $this->followingRedirects()
            ->from(route('contact'))
            ->post('/kontak', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSee('1 isian perlu diperbaiki')
            ->assertSee('Muat ulang halaman lalu coba lagi');
    }

    public function test_filled_honeypot_rejects_submission(): void
    {
        $response = $this->post('/kontak', $this->validPayload([
            'website' => 'http://spam.example',
        ]));

        $response->assertSessionHasErrors('website');
        $response->assertSessionMissing('whatsapp_url');
    }

    public function test_validation_errors_are_shown_in_indonesian(): void
    {
        $invalid = [
            'name' => '',
            'message' => 'pendek',
        ];

        $this->from(route('contact'))
            ->post('/kontak', $invalid)
            ->assertSessionHasErrors(['name', 'message']);

        $this->from(route('contact'))
            ->followingRedirects()
            ->post('/kontak', $invalid)
            ->assertSee('Nama wajib diisi.')
            ->assertSee('Ceritakan singkat kebutuhan acara Anda (minimal 10 karakter).')
            ->assertSee('isian perlu diperbaiki');
    }

    public function test_an_unknown_service_is_rejected(): void
    {
        $this->from(route('contact'))
            ->post('/kontak', $this->validPayload(['service_id' => 999999]))
            ->assertSessionHasErrors('service_id');
    }

    public function test_old_input_is_preserved_after_validation_error(): void
    {
        $this->from(route('contact'))
            ->followingRedirects()
            ->post('/kontak', [
                'name' => 'Budi',
                'location' => 'Bogor',
                'message' => 'pendek',
            ])
            ->assertSee('value="Budi"', false)
            ->assertSee('value="Bogor"', false);
    }

    public function test_too_many_submissions_are_throttled(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->post('/kontak', $this->validPayload(['name' => 'Pengirim '.$i]))
                ->assertRedirect(route('contact').'#formulir');
        }

        $this->post('/kontak', $this->validPayload(['name' => 'Ketiga puluh satu']))
            ->assertStatus(429)
            ->assertSee('Terlalu banyak percobaan')
            ->assertSee('<title>Terlalu banyak percobaan | MR Global Events &amp; Solutions</title>', false);
    }
}
