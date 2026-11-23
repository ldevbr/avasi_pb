<?php

namespace Tests\Unit\Actions;

use App\Actions\UploadFile;
use App\Models\FileEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class UploadFileTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_sanitizes_hostile_file_names(): void
    {
        Storage::fake('s3');
        $user = User::factory()->create();

        $entry = app(UploadFile::class)->handle($user, null, UploadedFile::fake()->create('../../etc/passwd.txt', 1));
        $this->assertSame('passwd.txt', $entry->name);

        $long = str_repeat('á', 300).'.pdf';
        $this->assertSame(255, mb_strlen(app(UploadFile::class)->handle($user, null, UploadedFile::fake()->create($long, 1))->name));
        $this->assertStringEndsWith('.pdf', FileEntry::latest('id')->first()->name);
        $this->assertSame('uploaded', Activity::latest('id')->first()->event);
    }

    public function test_rejects_blocked_files(): void
    {
        Storage::fake('s3');
        $this->expectException(InvalidArgumentException::class);

        app(UploadFile::class)->handle(User::factory()->create(), null, UploadedFile::fake()->create('x.php.jpg', 1));
    }
}
