<?php

namespace Tests\Feature;

use Tests\TestCase;

class PanelShellTest extends TestCase
{
    public function test_root_redirects_to_panel(): void
    {
        $this->get('/')->assertRedirect('/painel');
    }

    public function test_login_page_renders_in_portuguese_by_default(): void
    {
        $this->get('/painel/login')->assertOk()->assertSee('Entrar');
    }
}
