<?php

namespace Tests\Feature\Filament\Pages;

use App\Filament\Pages\Auth\EditProfile;
use App\Filament\Pages\Auth\Login;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EditProfileTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_updates_name_and_avatar(): void
    {
        Storage::fake('s3-public');
        $user = User::factory()->create();
        $this->actingAs($user);
        Filament::setCurrentPanel('painel');

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Novo Nome',
                'avatar_path' => UploadedFile::fake()->image('foto.png'),
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Novo Nome', $user->name);
        $this->assertNotNull($user->avatar_path);
        Storage::disk('s3-public')->assertExists($user->avatar_path);
        $this->assertSame(Storage::disk('s3-public')->url($user->avatar_path), $user->getFilamentAvatarUrl());
    }

    public function test_mfa_is_optional_and_can_be_enabled(): void
    {
        $user = User::factory()->create();

        Filament::setCurrentPanel('painel');
        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoFormErrors();
        $this->assertAuthenticatedAs($user);

        $this->assertFalse(Filament::getCurrentOrDefaultPanel()->isMultiFactorAuthenticationRequired());
        $this->assertNotEmpty(Filament::getMultiFactorAuthenticationProviders());

        Livewire::test(EditProfile::class)->assertSee(__('filament-panels::auth/multi-factor/app/provider.management_schema.actions.label'));
    }
}
