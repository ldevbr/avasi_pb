<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ComponentTestPageControllerTest extends TestCase
{
    public function test_the_catalog_test_page_only_exists_in_the_local_environment(): void
    {
        $this->assertFalse(app()->isLocal());
        $this->assertFalse(Route::has('components.test-page'));
    }
}
