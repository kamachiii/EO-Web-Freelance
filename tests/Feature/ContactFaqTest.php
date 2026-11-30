<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_lists_faq_and_faq_schema(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/kontak');

        $response->assertOk()
            ->assertSee('Pertanyaan umum')
            ->assertSee('Apakah konsultasi dikenakan biaya?')
            ->assertSee('Area mana saja yang dilayani?')
            ->assertSee('Bagaimana cara meminta penawaran?');

        $content = $response->getContent();

        $this->assertStringContainsString('"@type":"FAQPage"', $content);
        $this->assertStringContainsString('"@type":"Question"', $content);
    }
}
