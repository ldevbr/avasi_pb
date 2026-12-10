<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Domain;
use App\Models\Lead;
use App\Models\Site;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\CreatesForms;
use Tests\TestCase;

class SubmitFormControllerTest extends TestCase
{
    use CreatesForms, LazilyRefreshDatabase;

    private function siteOn(string $hostname): Site
    {
        $site = Site::factory()->create();
        Domain::factory()->for($site)->active()->primary()->create(['hostname' => $hostname]);

        return $site;
    }

    public function test_visitor_submits_a_form_on_the_site_host_and_gets_json(): void
    {
        Notification::fake();
        $form = $this->formWith(site: $this->siteOn('loja-ana.com.br'));
        app(CurrentAccount::class)->clear();

        $response = $this->postJson('http://loja-ana.com.br/_pb/forms/'.$form->id, ['nome' => 'Ana', 'email' => 'ana@exemplo.com', 'utm_source' => 'google']);

        $response->assertOk()->assertJson(['status' => 'accepted', 'message' => __('forms.public.success')]);
        $this->assertSame(['utm_source' => 'google'], Lead::withoutGlobalScope(Lead::ACCOUNT_SCOPE)->sole()->utm);
        $this->assertSame([], $response->headers->getCookies());
    }

    public function test_invalid_submission_answers_422_with_field_errors(): void
    {
        $form = $this->formWith(site: $this->siteOn('loja-ana.com.br'));
        app(CurrentAccount::class)->clear();

        $this->postJson('http://loja-ana.com.br/_pb/forms/'.$form->id, ['nome' => 'Ana'])
            ->assertUnprocessable()
            ->assertJsonPath('status', 'invalid')
            ->assertJsonStructure(['errors' => ['email']]);
    }

    public function test_form_of_another_site_is_not_found(): void
    {
        $this->siteOn('loja-ana.com.br');
        $foreign = $this->formWith(site: $this->siteOn('outra-loja.com.br'));
        app(CurrentAccount::class)->clear();

        $this->postJson('http://loja-ana.com.br/_pb/forms/'.$foreign->id, ['nome' => 'X', 'email' => 'x@exemplo.com'])->assertNotFound();
        $this->postJson('http://app.avasi.test/_pb/forms/'.$foreign->id, ['nome' => 'X', 'email' => 'x@exemplo.com'])->assertNotFound();
        $this->assertSame(0, Lead::withoutGlobalScope(Lead::ACCOUNT_SCOPE)->count());
    }
}
