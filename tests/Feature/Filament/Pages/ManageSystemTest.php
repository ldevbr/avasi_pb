<?php

namespace Tests\Feature\Filament\Pages;

use App\Actions\SaveSystemSettings;
use App\Filament\Admin\Pages\ManageSystem;
use App\Models\Permission;
use App\Models\User;
use App\Settings\SystemSettings;
use App\Support\SystemSettingsReader;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class ManageSystemTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');

        Storage::fake('s3-public');
    }

    /**
     * @param  list<string>  $permissions
     */
    private function userWith(array $permissions): User
    {
        $user = User::factory()->create();

        $user->givePermissionTo(array_map(
            fn (string $permission): Permission => Permission::findOrCreate($permission),
            $permissions,
        ));

        return $user;
    }

    private function editor(): User
    {
        return $this->userWith(['settings.system.view', 'settings.system.update']);
    }

    /**
     * Loads the settings straight from the repository, bypassing the
     * instance kept in the container during the test.
     */
    private function storedSettings(): SystemSettings
    {
        return new SystemSettings;
    }

    public function test_requires_settings_view_permission(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(ManageSystem::class)->assertForbidden();

        $this->get(ManageSystem::getUrl())->assertForbidden();
    }

    public function test_page_lives_under_the_settings_group_with_its_slug(): void
    {
        $this->assertSame('settings', ManageSystem::getNavigationGroup());
        $this->assertStringEndsWith('/admin/configuracoes/sistema', ManageSystem::getUrl());
    }

    public function test_viewer_sees_the_current_values(): void
    {
        $this->actingAs($this->userWith(['settings.system.view']));

        $this->get(ManageSystem::getUrl())
            ->assertOk()
            ->assertSee(__('settings.system.tabs.identity'))
            ->assertSee(__('settings.system.tabs.communication'))
            ->assertSee(__('settings.system.tabs.behavior'));

        Livewire::test(ManageSystem::class)
            ->assertOk()
            ->assertFormSet([
                'site_name' => config('app.name'),
                'primary_color' => '#2563eb',
                'timezone' => 'America/Sao_Paulo',
                'locale' => 'pt_BR',
                'password_reset_enabled' => true,
                'maintenance_enabled' => false,
            ]);
    }

    public function test_cannot_save_without_update_permission(): void
    {
        $this->actingAs($this->userWith(['settings.system.view']));

        Livewire::test(ManageSystem::class)
            ->assertFormFieldDisabled('site_name')
            ->assertFormFieldDisabled('locale')
            ->fillForm(['site_name' => 'Nome Indevido'])
            ->call('save');

        $this->assertSame(config('app.name'), $this->storedSettings()->site_name);
        $this->assertSame(0, Activity::query()->where('log_name', 'settings')->count());
    }

    public function test_save_action_rejects_actor_without_update_permission(): void
    {
        $viewer = $this->userWith(['settings.system.view']);

        $this->expectException(AuthorizationException::class);

        app(SaveSystemSettings::class)->handle($viewer, ['site_name' => 'Nome Indevido']);
    }

    public function test_saving_updates_settings_and_writes_audit_entry(): void
    {
        $editor = $this->editor();
        $this->actingAs($editor);

        Livewire::test(ManageSystem::class)
            ->assertFormFieldEnabled('site_name')
            ->fillForm([
                'site_name' => 'Acme Gestão',
                'primary_color' => '#ff5500',
                'support_email' => 'suporte@acme.test',
                'timezone' => 'America/Manaus',
                'locale' => 'en',
                'password_reset_enabled' => false,
            ])
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertNotified();

        $stored = $this->storedSettings();

        $this->assertSame('Acme Gestão', $stored->site_name);
        $this->assertSame('#ff5500', $stored->primary_color);
        $this->assertSame('suporte@acme.test', $stored->support_email);
        $this->assertSame('America/Manaus', $stored->timezone);
        $this->assertSame('en', $stored->locale);
        $this->assertFalse($stored->password_reset_enabled);

        $activity = Activity::query()->where('log_name', 'settings')->sole();

        $this->assertSame('updated', $activity->event);
        $this->assertTrue($activity->causer->is($editor));
        $this->assertEqualsCanonicalizing(
            ['site_name', 'primary_color', 'support_email', 'timezone', 'locale', 'password_reset_enabled'],
            $activity->properties->get('changed'),
        );
        $this->assertSame('Acme Gestão', $activity->attribute_changes->get('attributes')['site_name']);
        $this->assertSame(config('app.name'), $activity->attribute_changes->get('old')['site_name']);
    }

    public function test_file_paths_are_logged_as_changed(): void
    {
        $editor = $this->editor();

        app(SaveSystemSettings::class)->handle($editor, ['logo_light_path' => 'branding/logo.png']);

        $activity = Activity::query()->where('log_name', 'settings')->sole();

        $this->assertSame(['logo_light_path'], $activity->properties->get('changed'));
        $this->assertSame('changed', $activity->attribute_changes->get('attributes')['logo_light_path']);
        $this->assertArrayNotHasKey('logo_light_path', $activity->attribute_changes->get('old') ?? []);
        $this->assertSame('branding/logo.png', $this->storedSettings()->logo_light_path);
    }

    public function test_saving_without_changes_writes_no_audit_entry(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ManageSystem::class)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(0, Activity::query()->where('log_name', 'settings')->count());
    }

    public function test_rejects_invalid_locale_and_color(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ManageSystem::class)
            ->fillForm([
                'locale' => 'fr',
                'primary_color' => 'blue',
            ])
            ->call('save')
            ->assertHasFormErrors(['locale', 'primary_color']);

        $stored = $this->storedSettings();

        $this->assertSame('pt_BR', $stored->locale);
        $this->assertSame('#2563eb', $stored->primary_color);
    }

    public function test_rejects_invalid_emails_and_timezone(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ManageSystem::class)
            ->fillForm([
                'site_name' => '',
                'mail_from_address' => 'not-an-email',
                'support_email' => 'also-not-an-email',
                'timezone' => 'Mars/Olympus',
            ])
            ->call('save')
            ->assertHasFormErrors(['site_name', 'mail_from_address', 'support_email', 'timezone']);
    }

    public function test_uploaded_logo_is_stored_on_the_public_disk(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ManageSystem::class)
            ->fillForm([
                'logo_light_path' => UploadedFile::fake()->image('logo.png', 200, 60),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $path = $this->storedSettings()->logo_light_path;

        $this->assertNotNull($path);
        $this->assertStringStartsWith('branding/', $path);
        Storage::disk('s3-public')->assertExists($path);
        $this->assertSame(Storage::disk('s3-public')->url($path), app(SystemSettingsReader::class)->logoLightUrl());
    }

    public function test_rejects_favicon_with_unsupported_type(): void
    {
        $this->actingAs($this->editor());

        Livewire::test(ManageSystem::class)
            ->fillForm([
                'favicon_path' => UploadedFile::fake()->image('favicon.jpg'),
            ])
            ->call('save')
            ->assertHasFormErrors(['favicon_path']);
    }
}
