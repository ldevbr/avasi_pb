<?php

namespace Tests\Feature\Filament\Resources\Announcements;

use App\Filament\Resources\Announcements\AnnouncementResource;
use App\Filament\Resources\Announcements\Pages\ListAnnouncements;
use App\Models\Announcement;
use App\Models\AnnouncementRecipient;
use App\Models\Role;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnnouncementResourceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_recipient_without_permission_can_open_own_announcement_and_non_recipient_gets_403(): void
    {
        $announcement = Announcement::factory()->create();
        $recipient = User::factory()->create();
        AnnouncementRecipient::factory()->create(['announcement_id' => $announcement->id, 'user_id' => $recipient->id]);

        $url = AnnouncementResource::getUrl('view', ['record' => $announcement]);

        $this->actingAs($recipient)->get($url)->assertOk();
        $this->assertNotNull($announcement->recipients()->first()->read_at);

        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    public function test_list_scopes_to_own_announcements_without_permission(): void
    {
        $mine = Announcement::factory()->create();
        $other = Announcement::factory()->create();
        $user = User::factory()->create();
        AnnouncementRecipient::factory()->create(['announcement_id' => $mine->id, 'user_id' => $user->id]);

        Livewire::actingAs($user)->test(ListAnnouncements::class)
            ->assertCanSeeTableRecords([$mine])
            ->assertCanNotSeeTableRecords([$other]);
    }

    public function test_announcements_are_sent_from_the_admin_panel_only(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::findOrCreate(Role::ADMINISTRATOR));
        $this->actingAs($admin);

        Filament::setCurrentPanel('painel');
        $this->assertFalse(AnnouncementResource::canCreate());

        Filament::setCurrentPanel('admin');
        $this->assertTrue(AnnouncementResource::canCreate());
        $this->get(AnnouncementResource::getUrl('create', panel: 'admin'))->assertOk();
    }
}
