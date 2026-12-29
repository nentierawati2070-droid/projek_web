<?php

namespace Tests;

use App\Support\Settings;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Carbon;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Settings::flush();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        Settings::flush();

        parent::tearDown();
    }
}
