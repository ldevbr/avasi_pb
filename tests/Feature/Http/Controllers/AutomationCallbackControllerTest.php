<?php

namespace Tests\Feature\Http\Controllers;

use App\Enums\AutomationTaskStatus;
use App\Enums\CreativeSearchStatus;
use App\Models\Account;
use App\Models\AutomationTask;
use App\Models\Creative;
use App\Notifications\CreativeSearchCompleted;
use App\Support\AutomationSignature;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\CreatesAutomationTasks;
use Tests\Concerns\CreatesContexts;
use Tests\TestCase;

class AutomationCallbackControllerTest extends TestCase
{
    use CreatesAutomationTasks, CreatesContexts, LazilyRefreshDatabase;

    private const string SECRET = 'test-secret';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.automations.secret' => self::SECRET]);
    }

    public function test_completed_search_catalogues_the_ads_in_the_context_and_notifies(): void
    {
        Notification::fake();
        [$task, $search, $user] = $this->searchTask();
        Creative::factory()->for($search->context)->create(['account_id' => $search->account_id, 'external_id' => '111']);

        $this->answer($task, ['status' => 'completed', 'result' => ['ads' => [
            ['external_id' => '111', 'advertiser' => 'Curso Alfa'],
            ['external_id' => '222', 'advertiser' => 'Inglês Express', 'body' => 'Últimas vagas', 'platforms' => ['facebook', 'threads'], 'started_at' => '2026-12-01'],
        ]]])->assertOk()->assertExactJson(['applied' => true]);

        $this->assertSame(AutomationTaskStatus::Completed, $task->refresh()->status);
        $search->refresh();
        $this->assertSame(CreativeSearchStatus::Completed, $search->status);
        $this->assertSame([1, 1], [$search->new_count, $search->known_count]);
        $creative = Creative::withoutGlobalScopes()->where('external_id', '222')->sole();
        $this->assertSame([$search->context_id, $search->id, ['facebook']], [$creative->context_id, $creative->creative_search_id, $creative->platforms]);
        Notification::assertSentTo($user, CreativeSearchCompleted::class);
    }

    public function test_completed_search_keeps_the_first_media_links_and_refreshes_known_ads(): void
    {
        [$task, $search] = $this->searchTask();
        Creative::factory()->for($search->context)->create(['account_id' => $search->account_id, 'external_id' => '111', 'image_url' => 'https://scontent.xx.fbcdn.net/antigo.jpg']);

        $this->answer($task, ['status' => 'completed', 'result' => ['ads' => [
            ['external_id' => '111', 'advertiser' => 'Curso Alfa', 'image_urls' => ['https://scontent.xx.fbcdn.net/novo.jpg']],
            ['external_id' => '222', 'advertiser' => 'Inglês Express', 'image_urls' => ['https://scontent.xx.fbcdn.net/capa.jpg', 'https://scontent.xx.fbcdn.net/outra.jpg'], 'video_urls' => ['https://video.xx.fbcdn.net/aula.mp4']],
            ['external_id' => '333', 'advertiser' => 'Talk Já', 'image_urls' => [], 'video_urls' => []],
        ]]])->assertOk();

        $this->assertSame([
            '111' => ['https://scontent.xx.fbcdn.net/novo.jpg', null],
            '222' => ['https://scontent.xx.fbcdn.net/capa.jpg', 'https://video.xx.fbcdn.net/aula.mp4'],
            '333' => [null, null],
        ], Creative::withoutGlobalScopes()->orderBy('external_id')->get()->mapWithKeys(fn (Creative $creative): array => [$creative->external_id => [$creative->image_url, $creative->video_url]])->all());
    }

    public function test_repeated_answer_is_ignored(): void
    {
        [$task] = $this->searchTask();
        $answer = ['status' => 'completed', 'result' => ['ads' => [['external_id' => '222', 'advertiser' => 'Inglês Express']]]];

        $this->answer($task, $answer)->assertOk()->assertExactJson(['applied' => true]);
        $this->answer($task, $answer)->assertOk()->assertExactJson(['applied' => false]);

        $this->assertSame(1, Creative::withoutGlobalScopes()->count());
    }

    #[DataProvider('failures')]
    public function test_failed_search_keeps_a_known_reason(string $error, string $stored): void
    {
        [$task, $search] = $this->searchTask();

        $this->answer($task, ['status' => 'failed', 'error' => $error])->assertOk();

        $this->assertSame([AutomationTaskStatus::Failed, $error], [$task->refresh()->status, $task->error]);
        $this->assertSame([CreativeSearchStatus::Failed, $stored], [$search->refresh()->status, $search->error]);
    }

    public static function failures(): array
    {
        return [
            'known reason' => ['blocked', 'blocked'],
            'unknown reason' => ['TimeoutError: page.goto', 'failed'],
        ];
    }

    #[DataProvider('badSignatures')]
    public function test_answers_without_a_valid_signature_are_refused(string $secret, int $age): void
    {
        [$task] = $this->searchTask();

        $this->answer($task, ['status' => 'completed', 'result' => ['ads' => []]], secret: $secret, timestamp: time() - $age)->assertUnauthorized();

        $this->assertSame(AutomationTaskStatus::Sent, $task->refresh()->status);
    }

    public static function badSignatures(): array
    {
        return [
            'other secret' => ['other-secret', 0],
            'old timestamp' => [self::SECRET, AutomationSignature::TOLERANCE_SECONDS + 60],
        ];
    }

    public function test_task_must_belong_to_the_account_in_the_answer(): void
    {
        [$task] = $this->searchTask();

        $this->answer($task, ['status' => 'completed', 'result' => ['ads' => []]], accountId: Account::factory()->create()->id)->assertNotFound();

        $this->assertSame(AutomationTaskStatus::Sent, $task->refresh()->status);
    }

    /**
     * @param  array<string, mixed>  $answer
     */
    private function answer(AutomationTask $task, array $answer, ?int $accountId = null, string $secret = self::SECRET, ?int $timestamp = null): TestResponse
    {
        $body = (string) json_encode(['id' => $task->uuid, 'account_id' => $accountId ?? $task->account_id, ...$answer]);
        $headers = [...AutomationSignature::headers($body, $secret, $timestamp), 'Content-Type' => 'application/json', 'Accept' => 'application/json'];

        return $this->call('POST', route('automations.callback'), server: $this->transformHeadersToServerVars($headers), content: $body);
    }
}
