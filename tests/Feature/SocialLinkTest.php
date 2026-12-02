<?php

namespace Tests\Feature;

use App\Filament\Resources\SocialLinks\Pages\ListSocialLinks;
use App\Models\SocialLink;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SocialLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_nothing_is_shown_while_no_account_is_active(): void
    {
        SocialLink::create(['platform' => 'instagram', 'url' => 'https://www.instagram.com/mrglobal', 'is_active' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Ikuti kami')
            ->assertDontSee('instagram.com')
            ->assertDontSee('sameAs', false);
    }

    public function test_active_accounts_appear_in_the_footer_and_structured_data(): void
    {
        SocialLink::create(['platform' => 'instagram', 'url' => 'https://www.instagram.com/mrglobal', 'sort_order' => 1]);
        SocialLink::create(['platform' => 'tiktok', 'url' => 'https://www.tiktok.com/@mrglobal', 'sort_order' => 2]);
        SocialLink::create(['platform' => 'youtube', 'url' => 'https://www.youtube.com/@mrglobal', 'is_active' => false]);

        $response = $this->get('/')->assertOk();

        $response->assertSee('Ikuti kami')
            ->assertSee('href="https://www.instagram.com/mrglobal"', false)
            ->assertSee('TikTok')
            ->assertDontSee('youtube.com');

        $this->assertStringContainsString('"sameAs":["https://www.instagram.com/mrglobal","https://www.tiktok.com/@mrglobal"]', $response->getContent());
    }

    public function test_admin_can_add_an_account_and_reject_a_bad_link(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListSocialLinks::class)
            ->callAction('create', ['platform' => 'instagram', 'url' => 'bukan-tautan', 'is_active' => true])
            ->assertHasActionErrors(['url']);

        Livewire::test(ListSocialLinks::class)
            ->callAction('create', ['platform' => 'instagram', 'url' => 'https://www.instagram.com/mrglobal', 'is_active' => true])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('social_links', ['platform' => 'instagram', 'url' => 'https://www.instagram.com/mrglobal']);
        $this->get('/admin/social-links')->assertOk()->assertSee('Sosial media');
    }
}
