<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminMfaTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_panel_registers_app_authentication(): void
    {
        $providers = Filament::getPanel('admin')->getMultiFactorAuthenticationProviders();

        $this->assertArrayHasKey('app', $providers);
    }

    public function test_admin_profile_shows_two_factor_section(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get('/admin/profile')
            ->assertOk()
            ->assertSee('Autentikasi dua faktor (2FA)')
            ->assertSee('Aplikasi authenticator');
    }

    public function test_user_stores_secret_and_recovery_codes_encrypted(): void
    {
        $user = User::factory()->create();

        $this->assertInstanceOf(HasAppAuthentication::class, $user);
        $this->assertInstanceOf(HasAppAuthenticationRecovery::class, $user);

        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        $user->saveAppAuthenticationRecoveryCodes(['kode-satu', 'kode-dua']);

        $fresh = $user->fresh();

        $this->assertSame('JBSWY3DPEHPK3PXP', $fresh->getAppAuthenticationSecret());
        $this->assertSame(['kode-satu', 'kode-dua'], $fresh->getAppAuthenticationRecoveryCodes());

        $raw = DB::table('users')->where('id', $user->id)->first();

        $this->assertNotSame('JBSWY3DPEHPK3PXP', $raw->app_authentication_secret);
        $this->assertStringNotContainsString('kode-satu', (string) $raw->app_authentication_recovery_codes);
    }
}
