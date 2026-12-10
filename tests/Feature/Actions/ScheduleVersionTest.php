<?php

namespace Tests\Feature\Actions;

use App\Actions\ScheduleVersion;
use App\Enums\PageVersionStatus;
use App\Jobs\PublishScheduledVersions;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\CreatesPages;
use Tests\TestCase;

class ScheduleVersionTest extends TestCase
{
    use CreatesPages, LazilyRefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_scheduled_snapshot_goes_live_when_its_time_comes(): void
    {
        $this->travelTo('2026-12-10 10:00:00');
        $blocks = [$this->makeBlock('hero.centered', ['data' => ['title' => 'Black Friday']])];
        $page = $this->pageWith(draft: $blocks, published: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Antes']])]);

        app(ScheduleVersion::class)->handle($this->variantOf($page), Carbon::parse('2026-12-10 12:00:00'));

        (new PublishScheduledVersions)->handle();
        $this->assertSame('Antes', $this->variantOf($page)->publishedVersion->blocks[0]['data']['title']);

        $this->travelTo('2026-12-10 12:00:30');
        (new PublishScheduledVersions)->handle();

        $variant = $this->variantOf($page);
        $this->assertSame('Black Friday', $variant->publishedVersion->blocks[0]['data']['title']);
        $this->assertSame(0, $variant->versions()->where('status', PageVersionStatus::Scheduled)->count());
        $this->assertNull($variant->draftVersion, 'A draft equal to what went live is dropped.');
    }

    public function test_draft_edited_after_scheduling_stays_as_pending_changes(): void
    {
        $this->travelTo('2026-12-10 10:00:00');
        $page = $this->pageWith(draft: [$this->makeBlock('hero.centered', ['data' => ['title' => 'Agendado']])]);
        app(ScheduleVersion::class)->handle($this->variantOf($page), Carbon::parse('2026-12-10 11:00:00'));
        $draft = $this->variantOf($page)->draftVersion;
        $draft->update(['blocks' => [$this->makeBlock('hero.centered', ['data' => ['title' => 'Editado depois']])]]);

        $this->travelTo('2026-12-10 11:01:00');
        (new PublishScheduledVersions)->handle();

        $variant = $this->variantOf($page);
        $this->assertSame('Agendado', $variant->publishedVersion->blocks[0]['data']['title']);
        $this->assertSame('Editado depois', $variant->draftVersion->blocks[0]['data']['title']);
    }

    public function test_rejects_a_time_in_the_past(): void
    {
        $this->travelTo('2026-12-10 10:00:00');
        $page = $this->pageWith();

        $this->expectException(ValidationException::class);

        app(ScheduleVersion::class)->handle($this->variantOf($page), Carbon::parse('2026-12-10 09:00:00'));
    }
}
