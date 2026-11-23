<?php

namespace Tests\Feature;

use App\Models\FileEntry;
use App\Models\Permission;
use App\Models\User;
use App\Support\MediaUrl;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Tests\TestCase;

class ShowMediaControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private function media(string $name, string $mime): Media
    {
        Storage::fake('s3');
        $entry = FileEntry::factory()->create(['name' => $name, 'mime_type' => $mime]);

        return $entry->addMedia(UploadedFile::fake()->createWithContent($name, 'conteudo'))
            ->toMediaCollection('file');
    }

    private function viewer(): User
    {
        $user = User::factory()->create();
        $user->givePermissionTo(Permission::findOrCreate('files.view'));

        return $user;
    }

    public function test_authorized_user_downloads_through_signed_url(): void
    {
        $media = $this->media('contrato.txt', 'text/plain');

        $this->actingAs($this->viewer())->get(MediaUrl::for($media))
            ->assertOk()
            ->assertHeader('Content-Disposition', 'attachment; filename=contrato.txt');
    }

    public function test_svg_is_forced_to_download_even_when_inline_requested(): void
    {
        $media = $this->media('logo.svg', 'image/svg+xml');
        $media->update(['mime_type' => 'image/svg+xml']);

        $response = $this->actingAs($this->viewer())->get(MediaUrl::for($media, inline: true));

        $this->assertStringStartsWith('attachment', $response->headers->get('Content-Disposition'));
    }

    public function test_expired_signature_is_rejected(): void
    {
        $media = $this->media('contrato.txt', 'text/plain');
        $url = MediaUrl::for($media);

        $this->travel(6)->minutes();

        $this->actingAs($this->viewer())->get($url)->assertForbidden();
    }

    public function test_user_without_files_view_is_forbidden(): void
    {
        $media = $this->media('contrato.txt', 'text/plain');

        $this->actingAs(User::factory()->create())->get(MediaUrl::for($media))->assertForbidden();
    }

    public function test_guest_is_redirected_to_panel_login(): void
    {
        $media = $this->media('contrato.txt', 'text/plain');

        $this->get(MediaUrl::for($media))->assertRedirect(route('filament.painel.auth.login'));
    }
}
