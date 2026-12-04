<?php

namespace Tests;

use App\Support\SeasonTheme;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        SeasonTheme::flush();
    }
}
