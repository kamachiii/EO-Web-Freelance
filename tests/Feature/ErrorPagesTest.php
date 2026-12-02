<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->get('/__abort/{code}', fn (int $code) => abort($code));
    }

    public function test_expired_session_page_is_branded_and_links_back_to_the_form(): void
    {
        $this->get('/__abort/419')
            ->assertStatus(419)
            ->assertSee('Halaman kedaluwarsa')
            ->assertSee('belum kami terima')
            ->assertSee(route('contact'), false)
            ->assertDontSee('Page Expired');
    }

    public function test_server_error_and_maintenance_pages_are_branded(): void
    {
        $this->get('/__abort/500')
            ->assertStatus(500)
            ->assertSee('Terjadi kesalahan di server')
            ->assertSee('https://wa.me/', false)
            ->assertDontSee('Server Error');

        $this->get('/__abort/503')
            ->assertStatus(503)
            ->assertSee('Situs sedang dalam pemeliharaan');
    }

    public function test_server_error_and_maintenance_pages_do_not_query_the_database(): void
    {
        DB::enableQueryLog();
        DB::flushQueryLog();

        $this->get('/__abort/500')->assertStatus(500);
        $this->get('/__abort/503')->assertStatus(503);

        $queries = array_filter(
            DB::getQueryLog(),
            fn (array $query): bool => ! str_contains($query['query'], 'sessions'),
        );

        $this->assertSame([], array_values($queries), 'Halaman 500 dan 503 tidak boleh membaca database.');
    }
}
