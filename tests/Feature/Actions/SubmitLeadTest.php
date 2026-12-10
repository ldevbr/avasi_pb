<?php

namespace Tests\Feature\Actions;

use App\Actions\SubmitLead;
use App\Enums\LeadStatus;
use App\Jobs\DeliverLeadWebhook;
use App\Models\Form;
use App\Models\Lead;
use App\Models\PageStat;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesForms;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class SubmitLeadTest extends TestCase
{
    use CreatesForms, CreatesPages, LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake();
        Notification::fake();
    }

    /**
     * @param  array<string, mixed>  $input
     * @param  array<string, string>  $utm
     * @return array<string, mixed>
     */
    private function submit(Form $form, array $input, array $utm = [], $variant = null): array
    {
        return app(SubmitLead::class)->handle($form, $input, [
            'page' => $variant?->page,
            'variant' => $variant,
            'utm' => $utm,
            'ip' => '203.0.113.5',
            'user_agent' => 'Mozilla/5.0',
        ]);
    }

    public function test_accepted_lead_is_saved_integrated_and_counted_as_a_conversion(): void
    {
        $page = $this->pageWith();
        $form = $this->formWith(site: $page->site, settings: ['webhook_url' => 'https://hooks.exemplo.com/lead']);
        $variant = $this->variantOf($page);

        $result = $this->submit($form, ['nome' => 'Ana', 'email' => 'ana@exemplo.com'], ['utm_source' => 'meta'], $variant);

        $this->assertSame('accepted', $result['status']);
        $lead = Lead::query()->sole();
        $this->assertSame(LeadStatus::Accepted, $lead->status);
        $this->assertSame(['nome' => 'Ana', 'email' => 'ana@exemplo.com'], $lead->data);
        $this->assertSame(['utm_source' => 'meta'], $lead->utm);
        $this->assertSame($variant->id, $lead->page_variant_id);
        $this->assertNotSame('203.0.113.5', $lead->ip_hash);
        $this->assertSame(1, PageStat::query()->where('page_variant_id', $variant->id)->sole()->conversions);
        Queue::assertPushed(DeliverLeadWebhook::class, fn (DeliverLeadWebhook $job): bool => $job->leadId === $lead->id);
    }

    public function test_required_fields_and_types_are_checked_on_the_server(): void
    {
        $form = $this->formWith();

        try {
            $this->submit($form, ['nome' => '', 'email' => 'nao-e-email']);
            $this->fail('Invalid input should have been rejected.');
        } catch (ValidationException $exception) {
            $this->assertEqualsCanonicalizing(['nome', 'email'], array_keys($exception->errors()));
            $this->assertSame(0, Lead::count());
        }
    }

    public function test_blocking_rule_keeps_the_lead_with_its_reason_and_never_integrates(): void
    {
        $form = $this->formWith(
            fields: [$this->field('email', 'email', ['required' => true]), $this->field('investimento', 'select', ['options' => ['Até R$ 1 mil', 'Acima de R$ 5 mil']])],
            rules: [$this->rule([['field:investimento', 'not_equals', 'Acima de R$ 5 mil']], [['block', 'Atendemos acima de R$ 5 mil.']])],
            settings: ['webhook_url' => 'https://hooks.exemplo.com/lead'],
        );

        $result = $this->submit($form, ['email' => 'ana@exemplo.com', 'investimento' => 'Até R$ 1 mil']);

        $this->assertSame(['blocked', 'Atendemos acima de R$ 5 mil.'], [$result['status'], $result['message']]);
        $lead = Lead::query()->sole();
        $this->assertSame(LeadStatus::Blocked, $lead->status);
        $this->assertSame(1, $lead->blocked_rule);
        $this->assertSame('Atendemos acima de R$ 5 mil.', $lead->block_reason);
        Queue::assertNothingPushed();
        Notification::assertNothingSent();
    }

    public function test_rules_can_skip_integrations_tag_and_redirect_with_utms(): void
    {
        $form = $this->formWith(
            fields: [$this->field('email', 'email'), $this->field('whatsapp', 'phone')],
            rules: [
                $this->rule([['field:whatsapp', 'not_starts_with', '+55']], [['skip_integrations'], ['add_tag', 'internacional']]),
                $this->rule([['utm:utm_source', 'equals', 'meta']], [['redirect', '/obrigado-meta']]),
            ],
            settings: ['webhook_url' => 'https://hooks.exemplo.com/lead', 'pass_utms' => true],
        );

        $result = $this->submit($form, ['email' => 'jo@exemplo.com', 'whatsapp' => '+1 555 123 4567'], ['utm_source' => 'meta']);

        $lead = Lead::query()->sole();
        $this->assertSame(LeadStatus::AcceptedWithoutIntegrations, $lead->status);
        $this->assertSame(['internacional'], $lead->tags);
        $this->assertSame('/obrigado-meta?utm_source=meta', $result['redirect']);
        Queue::assertNothingPushed();
    }

    public function test_hidden_fields_are_ignored_and_required_fields_enforced_by_rules(): void
    {
        $form = $this->formWith(
            fields: [$this->field('tipo', 'select', ['options' => ['Pessoa', 'Empresa']]), $this->field('empresa'), $this->field('cnpj')],
            rules: [
                $this->rule([['field:tipo', 'equals', 'Pessoa']], [['hide_field', 'empresa']]),
                $this->rule([['field:tipo', 'equals', 'Empresa']], [['require_field', 'cnpj']]),
            ],
        );

        $this->submit($form, ['tipo' => 'Pessoa', 'empresa' => 'ignorado']);
        $this->assertArrayNotHasKey('empresa', Lead::query()->sole()->data);

        $this->expectException(ValidationException::class);
        $this->submit($form, ['tipo' => 'Empresa', 'empresa' => 'ACME', 'cnpj' => '']);
    }

    public function test_honeypot_submission_pretends_success_without_saving(): void
    {
        $form = $this->formWith();

        $result = $this->submit($form, ['nome' => 'Bot', 'email' => 'bot@spam.com', SubmitLead::HONEYPOT => 'http://spam']);

        $this->assertSame('accepted', $result['status']);
        $this->assertSame(0, Lead::count());
    }

    public function test_repeated_email_within_a_day_is_blocked_when_enabled(): void
    {
        $form = $this->formWith(settings: ['block_duplicates' => true]);

        $this->submit($form, ['nome' => 'Ana', 'email' => 'ana@exemplo.com']);
        $second = $this->submit($form, ['nome' => 'Ana', 'email' => 'ana@exemplo.com']);

        $this->assertSame('blocked', $second['status']);
        $this->assertSame([LeadStatus::Accepted, LeadStatus::Blocked], Lead::query()->orderBy('id')->pluck('status')->all());
    }

    public function test_privacy_consent_is_required_when_enabled(): void
    {
        $form = $this->formWith(settings: ['consent_required' => true]);

        try {
            $this->submit($form, ['nome' => 'Ana', 'email' => 'ana@exemplo.com']);
            $this->fail('Consent should be required.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('_consent', $exception->errors());
        }

        $this->assertSame('accepted', $this->submit($form, ['nome' => 'Ana', 'email' => 'ana@exemplo.com', '_consent' => '1'])['status']);
    }
}
