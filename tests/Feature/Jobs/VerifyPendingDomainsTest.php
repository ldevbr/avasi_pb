<?php

namespace Tests\Feature\Jobs;

use App\Jobs\VerifyDomainDns;
use App\Jobs\VerifyPendingDomains;
use App\Models\Domain;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class VerifyPendingDomainsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_queues_a_check_for_pending_and_failing_custom_domains_of_every_account(): void
    {
        Queue::fake();
        $pending = Domain::factory()->create();
        $failing = Domain::factory()->failing()->create();
        Domain::factory()->active()->create();
        Domain::factory()->temporary()->create();

        (new VerifyPendingDomains)->handle();

        Queue::assertPushed(VerifyDomainDns::class, 2);
        Queue::assertPushed(VerifyDomainDns::class, fn (VerifyDomainDns $job): bool => $job->domainId === $pending->id && $job->accountId === $pending->account_id);
        Queue::assertPushed(VerifyDomainDns::class, fn (VerifyDomainDns $job): bool => $job->domainId === $failing->id && $job->accountId === $failing->account_id);
    }
}
