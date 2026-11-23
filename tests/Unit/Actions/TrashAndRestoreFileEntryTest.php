<?php

namespace Tests\Unit\Actions;

use App\Actions\RestoreFileEntry;
use App\Actions\TrashFileEntry;
use App\Models\FileEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class TrashAndRestoreFileEntryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_trash_and_restore_carry_descendants_together(): void
    {
        $user = User::factory()->create();
        $folder = FileEntry::factory()->folder()->create();
        $child = FileEntry::factory()->create(['parent_id' => $folder->id]);

        app(TrashFileEntry::class)->handle($user, $folder);

        $this->assertSoftDeleted($folder);
        $this->assertSoftDeleted($child);

        app(RestoreFileEntry::class)->handle($user, $folder->fresh());

        $this->assertNotSoftDeleted($folder);
        $this->assertNotSoftDeleted($child);
    }

    public function test_restore_moves_to_root_when_parent_still_trashed(): void
    {
        $user = User::factory()->create();
        $folder = FileEntry::factory()->folder()->create();
        $child = FileEntry::factory()->create(['parent_id' => $folder->id]);

        app(TrashFileEntry::class)->handle($user, $folder);
        app(RestoreFileEntry::class)->handle($user, FileEntry::withTrashed()->find($child->id));

        $this->assertNull($child->fresh()->parent_id);
    }
}
