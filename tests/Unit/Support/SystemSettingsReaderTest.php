<?php

namespace Tests\Unit\Support;

use App\Settings\SystemSettings;
use App\Support\SystemSettingsReader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Spatie\LaravelSettings\SettingsMapper;
use Tests\TestCase;

/**
 * Uses eager `RefreshDatabase`: the schema must be migrated before a test
 * points the settings repository at a missing table, or the settings
 * migration itself would run against that table.
 */
class SystemSettingsReaderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Forget every resolved settings object so the next resolution reads the
     * repository configuration again.
     */
    private function freshReader(): SystemSettingsReader
    {
        $this->app->forgetInstance(SystemSettings::class);
        $this->app->forgetInstance(SettingsMapper::class);
        $this->app->forgetInstance(SystemSettingsReader::class);

        return $this->app->make(SystemSettingsReader::class);
    }

    /**
     * Simulates a database where the settings table was never created by
     * pointing the settings repository at a table that does not exist. The
     * real table is never dropped: DDL on MySQL commits the test transaction.
     */
    public function test_falls_back_to_config_when_settings_table_is_missing(): void
    {
        config(['settings.repositories.database.table' => 'settings_table_that_does_not_exist']);
        config(['mail.from.name' => 'Remetente Padrão', 'mail.from.address' => 'padrao@example.test']);

        $reader = $this->freshReader();

        $this->assertSame(config('app.name'), $reader->siteName());
        $this->assertSame('pt_BR', $reader->locale());
        $this->assertSame('#2563eb', $reader->primaryColor());
        $this->assertSame('America/Sao_Paulo', $reader->timezone());
        $this->assertSame('Remetente Padrão', $reader->mailFromName());
        $this->assertSame('padrao@example.test', $reader->mailFromAddress());
        $this->assertNull($reader->logoLightUrl());
        $this->assertNull($reader->logoDarkUrl());
        $this->assertNull($reader->faviconUrl());
        $this->assertNull($reader->supportEmail());
        $this->assertNull($reader->supportPhone());
        $this->assertNull($reader->emailFooter());
        $this->assertTrue($reader->passwordResetEnabled());
        $this->assertFalse($reader->maintenanceEnabled());
        $this->assertNull($reader->maintenanceMessage());

        $this->artisan('about')->assertSuccessful();
    }

    public function test_falls_back_to_config_when_settings_rows_are_missing(): void
    {
        DB::table('settings')->where('group', 'system')->delete();

        $reader = $this->freshReader();

        $this->assertSame(config('app.name'), $reader->siteName());
        $this->assertSame(config('app.locale'), $reader->locale());
        $this->assertTrue($reader->passwordResetEnabled());
        $this->assertFalse($reader->maintenanceEnabled());
    }

    public function test_settings_migration_seeds_defaults_from_config(): void
    {
        $reader = $this->freshReader();

        $this->assertSame(config('app.name'), $reader->siteName());
        $this->assertSame(config('mail.from.name'), $reader->mailFromName());
        $this->assertSame(config('mail.from.address'), $reader->mailFromAddress());
        $this->assertSame('#2563eb', $reader->primaryColor());
        $this->assertSame('America/Sao_Paulo', $reader->timezone());
        $this->assertSame('pt_BR', $reader->locale());
        $this->assertTrue($reader->passwordResetEnabled());
        $this->assertFalse($reader->maintenanceEnabled());
    }

    public function test_reads_saved_values_and_builds_public_urls(): void
    {
        Storage::fake('s3-public');

        app(SystemSettings::class)->fill([
            'site_name' => 'Acme Gestão',
            'logo_light_path' => 'branding/light.png',
            'logo_dark_path' => 'branding/dark.png',
            'favicon_path' => 'branding/favicon.ico',
            'primary_color' => '#ff5500',
            'support_email' => 'suporte@acme.test',
            'maintenance_enabled' => true,
            'maintenance_message' => 'Voltamos às 18h.',
        ])->save();

        $reader = app(SystemSettingsReader::class);

        $this->assertSame('Acme Gestão', $reader->siteName());
        $this->assertSame(Storage::disk('s3-public')->url('branding/light.png'), $reader->logoLightUrl());
        $this->assertSame(Storage::disk('s3-public')->url('branding/dark.png'), $reader->logoDarkUrl());
        $this->assertSame(Storage::disk('s3-public')->url('branding/favicon.ico'), $reader->faviconUrl());
        $this->assertSame('#ff5500', $reader->primaryColor());
        $this->assertSame('suporte@acme.test', $reader->supportEmail());
        $this->assertTrue($reader->maintenanceEnabled());
        $this->assertSame('Voltamos às 18h.', $reader->maintenanceMessage());
    }

    public function test_reflects_values_saved_after_it_was_resolved(): void
    {
        $reader = app(SystemSettingsReader::class);

        $this->assertSame(config('app.name'), $reader->siteName());

        app(SystemSettings::class)->fill(['site_name' => 'Outro Nome'])->save();

        $this->assertSame('Outro Nome', $reader->siteName());
    }

    public function test_is_registered_as_a_scoped_binding(): void
    {
        $first = app(SystemSettingsReader::class);

        $this->assertSame($first, app(SystemSettingsReader::class));

        $this->app->forgetScopedInstances();

        $this->assertNotSame($first, app(SystemSettingsReader::class));
    }
}
