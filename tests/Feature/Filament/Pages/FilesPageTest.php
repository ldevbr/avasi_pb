<?php

namespace Tests\Feature\Filament\Pages;

use App\Filament\Admin\Pages\Files;
use App\Models\FileEntry;
use App\Models\Permission;
use App\Models\User;
use App\Support\MediaUrl;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class FilesPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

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

    public function test_clicking_a_folder_row_links_to_the_folder_and_shows_its_contents(): void
    {
        $folder = FileEntry::factory()->folder()->create(['name' => 'Contratos']);
        $inside = FileEntry::factory()->create(['name' => 'dentro.pdf', 'parent_id' => $folder->id]);
        $this->actingAs($this->userWith('files.view'));

        $this->get(Files::getUrl())->assertOk()->assertSee(Files::getUrl(['folder' => $folder->id]), false);

        Livewire::withQueryParams(['folder' => $folder->id])
            ->test(Files::class)
            ->assertCanSeeTableRecords([$inside])
            ->assertSee('Contratos');
    }

    public function test_folder_parameter_that_is_not_an_existing_folder_resets_to_the_root(): void
    {
        $file = FileEntry::factory()->create();
        $this->actingAs($this->userWith('files.view'));

        $component = Livewire::test(Files::class, ['folder' => $file->id]);

        $this->assertNull($component->instance()->currentFolder());
        $this->assertNull($component->instance()->folder);
    }

    public function test_renaming_to_a_name_with_a_slash_keeps_the_download_working(): void
    {
        Storage::fake('s3');
        Storage::fake('local');
        $user = $this->userWith('files.view', 'files.upload', 'files.update');
        $this->actingAs($user);

        Livewire::test(Files::class)
            ->callAction('upload', ['files' => [UploadedFile::fake()->createWithContent('original.txt', 'conteudo')]]);

        $entry = FileEntry::query()->firstOrFail();

        Livewire::test(Files::class)
            ->callTableAction('rename', $entry, ['name' => 'a/b.pdf'])
            ->assertHasNoTableActionErrors();

        $this->assertSame('a-b.pdf', $entry->fresh()->name);

        $this->get(MediaUrl::for($entry->getFirstMedia('file')))->assertOk();
    }
}
