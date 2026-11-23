<?php

namespace Tests\Unit\Actions;

use App\Actions\MoveFileEntry;
use App\Models\FileEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class MoveFileEntryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_cannot_move_folder_into_itself_or_descendant(): void
    {
        $user = User::factory()->create();
        $a = FileEntry::factory()->folder()->create();
        $b = FileEntry::factory()->folder()->create(['parent_id' => $a->id]);
        $c = FileEntry::factory()->folder()->create(['parent_id' => $b->id]);

        foreach ([$a, $c] as $target) {
            try {
                app(MoveFileEntry::class)->handle($user, $a, $target);
                $this->fail('Move should have been rejected.');
            } catch (InvalidArgumentException) {
                $this->assertNull($a->fresh()->parent_id);
            }
        }

        app(MoveFileEntry::class)->handle($user, $c, null);
        $this->assertNull($c->fresh()->parent_id);
    }
}
