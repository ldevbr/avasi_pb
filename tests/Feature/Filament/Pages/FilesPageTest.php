<?php

namespace Tests\Feature\Filament\Pages;

use App\Filament\Pages\Files;
use App\Models\FileEntry;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FilesPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function userWith(string ...$permissions): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(array_map(fn (string $name) => Permission::findOrCreate($name), $permissions));

        return $user;
    }

    public function test_user_without_files_view_cannot_open_page(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Files::class)->assertForbidden();
    }

    public function test_upload_action_stores_files_in_current_folder(): void
    {
        Storage::fake('s3');
        Storage::fake('local');
        $folder = FileEntry::factory()->folder()->create();
        $this->actingAs($this->userWith('files.view', 'files.upload'));

        Livewire::test(Files::class, ['folder' => $folder->id])
            ->callAction('upload', ['files' => [UploadedFile::fake()->create('relatorio.pdf', 10, 'application/pdf')]])
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('file_entries', ['name' => 'relatorio.pdf', 'parent_id' => $folder->id]);
    }

    public function test_actions_hidden_without_permissions(): void
    {
        $file = FileEntry::factory()->create();
        $this->actingAs($this->userWith('files.view'));

        Livewire::test(Files::class)
            ->assertActionHidden('upload')
            ->assertTableActionHidden('rename', $file)
            ->assertTableActionHidden('trash', $file);
    }
}
