<?php

namespace Tests\Feature\Filament\Pages;

use App\Filament\Admin\Pages\FilesTrash;
use App\Models\FileEntry;
use App\Models\Permission;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilesTrashPageTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel('admin');
    }

    public function test_trash_page_restores_and_force_deletes(): void
    {
        $user = User::factory()->create();
        $user->givePermissionTo(array_map(fn (string $n) => Permission::findOrCreate($n), ['files.view', 'files.restore', 'files.force-delete']));
        $this->actingAs($user);

        $a = FileEntry::factory()->create();
        $b = FileEntry::factory()->create();
        $a->delete();
        $b->delete();

        Livewire::test(FilesTrash::class)
            ->callTableAction('restore', $a)
            ->callTableAction('forceDelete', $b);

        $this->assertNotSoftDeleted($a);
        $this->assertDatabaseMissing('file_entries', ['id' => $b->id]);
    }
}
