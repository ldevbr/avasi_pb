<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\TestNotification;
use App\Settings\SystemSettings;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Symfony\Component\Mime\Email;
use Tests\TestCase;

class NotificationPreferencesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_queued_mail_uses_configured_sender_and_locale(): void
    {
        app(SystemSettings::class)->fill([
            'mail_from_address' => 'contato@acme.test',
            'mail_from_name' => 'Acme',
            'locale' => 'en',
        ])->save();

        $user = User::factory()->create();
        $user->notify(new TestNotification('2026-01-01 10:00:00'));

        $messages = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);

        /** @var Email $email */
        $email = $messages->first()->getOriginalMessage();
        $from = $email->getFrom()[0];

        $this->assertSame('contato@acme.test', $from->getAddress());
        $this->assertSame('Acme', $from->getName());
        $this->assertSame('Test notification', $email->getSubject());
    }
}
