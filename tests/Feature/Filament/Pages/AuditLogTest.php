<?php

namespace Tests\Feature\Filament\Pages;

use App\Filament\Admin\Pages\AuditLog;
use App\Models\Permission;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    private function auditor(): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('audit.view'));

        return $user;
    }

    public function test_requires_audit_view_permission(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(AuditLog::class)->assertForbidden();
    }

    public function test_lists_user_changes_with_translated_labels(): void
    {
        $auditor = $this->auditor();
        $this->actingAs($auditor);

        $target = User::factory()->create();
        $target->update(['name' => 'Novo Nome']);

        $activity = Activity::query()->where('log_name', 'user')->where('event', 'updated')->firstOrFail();

        Livewire::test(AuditLog::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$activity])
            ->assertSee(__('audit.log_names.user'))
            ->assertSee(__('audit.events.updated'));
    }

    public function test_labels_follow_the_current_locale(): void
    {
        $this->actingAs($this->auditor());
        app()->setLocale('en');

        $this->assertSame('User', AuditLog::logNameLabels()['user']);
        $this->assertSame('Created', AuditLog::eventLabels()['created']);

        app()->setLocale('pt_BR');

        $this->assertSame('Usuário', AuditLog::logNameLabels()['user']);
    }

    public function test_label_maps_cover_every_log_name_and_event(): void
    {
        $this->assertEqualsCanonicalizing(
            ['user', 'role', 'permission', 'file', 'folder', 'announcement', 'settings', 'account', 'site', 'domain', 'page', 'theme'],
            array_keys(AuditLog::logNameLabels()),
        );
        $this->assertEqualsCanonicalizing(
            ['created', 'updated', 'deleted', 'restored', 'activated', 'deactivated', 'uploaded', 'renamed', 'moved', 'sent', 'force-deleted', 'published', 'unpublished', 'scheduled'],
            array_keys(AuditLog::eventLabels()),
        );
    }

    public function test_changes_column_renders_array_values_without_error(): void
    {
        $this->actingAs($this->auditor());

        $activity = new Activity;
        $activity->log_name = 'settings';
        $activity->event = 'updated';
        $activity->description = 'updated';
        $activity->attribute_changes = [
            'attributes' => ['options' => ['a' => 1], 'enabled' => true, 'note' => null],
            'old' => ['options' => ['a' => 0], 'enabled' => false],
        ];
        $activity->save();

        Livewire::test(AuditLog::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$activity])
            ->assertSee('options: {"a":0} → {"a":1}')
            ->assertSee('enabled: '.__('common.no').' → '.__('common.yes'))
            ->assertSee('note: — → —');
    }

    public function test_settings_file_changes_render_as_translated_marker(): void
    {
        $this->actingAs($this->auditor());

        $activity = new Activity;
        $activity->log_name = 'settings';
        $activity->event = 'updated';
        $activity->description = 'updated';
        $activity->attribute_changes = [
            'attributes' => ['logo_light_path' => 'changed', 'site_name' => 'Acme'],
            'old' => ['site_name' => 'Start Kit'],
        ];
        $activity->save();

        Livewire::test(AuditLog::class)
            ->assertOk()
            ->assertSee('logo_light_path: '.__('audit.file_changed'))
            ->assertSee('site_name: Start Kit → Acme');
    }

    public function test_period_filter_label_is_translated(): void
    {
        $this->actingAs($this->auditor());
        app()->setLocale('en');

        $component = Livewire::test(AuditLog::class)->assertOk();

        $label = $component->instance()->getTable()->getFilter('period')->getLabel();

        $this->assertSame('Period', $label);
    }
}
