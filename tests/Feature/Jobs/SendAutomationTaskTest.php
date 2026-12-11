<?php

namespace Tests\Feature\Jobs;

use App\Actions\CompleteAutomationTask;
use App\Enums\AutomationTaskStatus;
use App\Enums\CreativeSearchStatus;
use App\Jobs\ExpireAutomationTasks;
use App\Jobs\SendAutomationTask;
use App\Models\AutomationTask;
use App\Services\AutomationClient;
use App\Support\AutomationSignature;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\CreatesAutomationTasks;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class SendAutomationTaskTest extends TestCase
{
    use CreatesAutomationTasks, CreatesContexts, LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.automations.url' => 'http://automations.test', 'services.automations.secret' => 'test-secret']);
    }

    public function test_task_is_sent_signed_with_its_account_and_callback(): void
    {
        Http::fake(['automations.test/*' => Http::response(['status' => 'queued'], 202)]);
        $task = AutomationTask::factory()->create();

        SendAutomationTask::dispatchSync($task->id);

        Http::assertSent(fn (Request $request): bool => $request->url() === 'http://automations.test/v1/tasks'
            && AutomationSignature::isValid($request->body(), $request->header(AutomationSignature::TIMESTAMP_HEADER)[0] ?? null, $request->header(AutomationSignature::SIGNATURE_HEADER)[0] ?? null, 'test-secret')
            && $request['id'] === $task->uuid
            && $request['account_id'] === $task->account_id
            && $request['type'] === 'ads_library.search'
            && $request['payload'] == $task->payload
            && $request['callback_url'] === route('automations.callback'));
        $this->assertSame(AutomationTaskStatus::Sent, $task->refresh()->status);
    }

    public function test_refused_task_fails_the_search_at_once(): void
    {
        Http::fake(['automations.test/*' => Http::response(['detail' => 'invalid payload'], 422)]);
        [$task, $search] = $this->searchTask();
        $task->update(['status' => AutomationTaskStatus::Pending, 'sent_at' => null]);

        SendAutomationTask::dispatchSync($task->id);

        $this->assertSame([AutomationTaskStatus::Failed, 'rejected'], [$task->refresh()->status, $task->error]);
        $this->assertSame([CreativeSearchStatus::Failed, 'rejected'], [$search->refresh()->status, $search->error]);
    }

    public function test_unreachable_service_is_retried(): void
    {
        Http::fake(['automations.test/*' => Http::response('', 503)]);
        $task = AutomationTask::factory()->create();

        try {
            (new SendAutomationTask($task->id))->handle(app(AutomationClient::class), app(CompleteAutomationTask::class));
            $this->fail('The job did not ask to be retried.');
        } catch (RequestException) {
            $this->assertSame(AutomationTaskStatus::Pending, $task->refresh()->status);
        }
    }

    public function test_an_answer_that_arrives_before_the_send_finishes_is_kept(): void
    {
        [$task] = $this->searchTask();
        $task->update(['status' => AutomationTaskStatus::Pending, 'sent_at' => null]);
        Http::fake(function () use ($task) {
            app(CompleteAutomationTask::class)->handle($task, AutomationTaskStatus::Completed, ['ads' => []]);

            return Http::response(['status' => 'queued'], 202);
        });

        SendAutomationTask::dispatchSync($task->id);

        $this->assertSame(AutomationTaskStatus::Completed, $task->refresh()->status);
    }

    public function test_tasks_without_an_answer_expire(): void
    {
        config(['services.automations.expire_after_minutes' => 120]);
        [$stale, $search] = $this->searchTask();
        $stale->forceFill(['created_at' => now()->subMinutes(121)])->save();
        $recent = AutomationTask::factory()->sent()->create();

        (new ExpireAutomationTasks)->handle(app(CompleteAutomationTask::class));

        $this->assertSame([AutomationTaskStatus::Failed, 'expired'], [$stale->refresh()->status, $stale->error]);
        $this->assertSame([CreativeSearchStatus::Failed, 'expired'], [$search->refresh()->status, $search->error]);
        $this->assertSame(AutomationTaskStatus::Sent, $recent->refresh()->status);
    }
}
