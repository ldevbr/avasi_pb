<?php

namespace App\Services;

use App\Models\AutomationTask;
use App\Support\AutomationSignature;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * Talks to the external automation service: hands it a task with the
 * account it belongs to and the URL where the answer must be sent.
 */
class AutomationClient
{
    public function isConfigured(): bool
    {
        return filled(config('services.automations.url')) && filled(config('services.automations.secret'));
    }

    /**
     * @throws RequestException when the service refuses or is unreachable
     */
    public function submit(AutomationTask $task): void
    {
        $body = json_encode([
            'id' => $task->uuid,
            'account_id' => $task->account_id,
            'type' => $task->type,
            'payload' => $task->payload,
            'callback_url' => $this->callbackUrl(),
        ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        Http::baseUrl(rtrim((string) config('services.automations.url'), '/'))
            ->timeout((int) config('services.automations.timeout'))
            ->acceptJson()
            ->withHeaders(AutomationSignature::headers($body, (string) config('services.automations.secret')))
            ->withBody($body, 'application/json')
            ->post('/v1/tasks')
            ->throw();
    }

    public function callbackUrl(): string
    {
        return config('services.automations.callback_url') ?: route('automations.callback');
    }
}
