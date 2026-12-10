<?php

namespace Tests\Feature\Jobs;

use App\Contracts\DnsResolver;
use App\Enums\LeadStatus;
use App\Jobs\DeliverLeadWebhook;
use App\Models\Account;
use App\Models\Lead;
use App\Models\Site;
use App\Models\User;
use App\Notifications\LeadIntegrationFailed;
use App\Support\CurrentAccount;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use RuntimeException;
use Tests\Concerns\CreatesForms;
use Tests\Fixtures\FakeDnsResolver;
use Tests\TestCase;

class DeliverLeadWebhookTest extends TestCase
{
    use CreatesForms, LazilyRefreshDatabase;

    private function lead(string $webhook, LeadStatus $status = LeadStatus::Accepted): Lead
    {
        $owner = User::factory()->create();
        $account = Account::factory()->ownedBy($owner)->create();
        $site = Site::factory()->for($account)->create();
        $form = $this->formWith(site: $site, settings: ['webhook_url' => $webhook]);

        $lead = new Lead(['site_id' => $site->id, 'form_id' => $form->id, 'data' => ['email' => 'ana@exemplo.com'], 'status' => $status, 'tags' => [], 'utm' => []]);
        $lead->account_id = $account->id;
        $lead->save();

        return $lead;
    }

    public function test_posts_the_lead_and_records_the_delivery(): void
    {
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(ips: ['hooks.exemplo.com' => ['198.51.100.20']]));
        Http::fake(['hooks.exemplo.com/*' => Http::response(['ok' => true])]);
        $lead = $this->lead('https://hooks.exemplo.com/lead', LeadStatus::IntegrationFailed);

        DeliverLeadWebhook::dispatchSync($lead->id, $lead->account_id);

        Http::assertSent(fn ($request): bool => $request->url() === 'https://hooks.exemplo.com/lead' && $request['data'] === ['email' => 'ana@exemplo.com']);
        $this->assertTrue($lead->deliveries()->sole()->success);
        $this->assertSame(LeadStatus::Accepted, $lead->refresh()->status);
    }

    public function test_failed_answer_is_recorded_and_retried(): void
    {
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(ips: ['hooks.exemplo.com' => ['198.51.100.20']]));
        Http::fake(['hooks.exemplo.com/*' => Http::response('erro', 500)]);
        $lead = $this->lead('https://hooks.exemplo.com/lead');

        try {
            (new DeliverLeadWebhook($lead->id, $lead->account_id))->handle(app(CurrentAccount::class), app(DnsResolver::class));
            $this->fail('A failed answer should make the job retry.');
        } catch (RuntimeException) {
            $this->assertSame(500, $lead->deliveries()->sole()->status_code);
        }
    }

    public function test_giving_up_marks_the_lead_and_notifies_the_owners(): void
    {
        Notification::fake();
        $lead = $this->lead('https://hooks.exemplo.com/lead');

        (new DeliverLeadWebhook($lead->id, $lead->account_id))->failed(new RuntimeException('down'));

        $this->assertSame(LeadStatus::IntegrationFailed, $lead->refresh()->status);
        Notification::assertSentTo($lead->site->account->users, LeadIntegrationFailed::class);
    }

    public function test_webhook_pointing_to_a_private_address_is_never_called(): void
    {
        Notification::fake();
        $this->app->instance(DnsResolver::class, new FakeDnsResolver(ips: ['hooks.exemplo.com' => ['10.0.0.5']]));
        Http::fake();
        $lead = $this->lead('https://hooks.exemplo.com/lead');

        DeliverLeadWebhook::dispatchSync($lead->id, $lead->account_id);

        Http::assertNothingSent();
        $this->assertSame(LeadStatus::IntegrationFailed, $lead->refresh()->status);
        $this->assertFalse($lead->deliveries()->sole()->success);
    }
}
