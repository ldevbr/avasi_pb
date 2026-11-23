<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Keep tests independent of the compiled Vite assets (public/build is not versioned).
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }
}
