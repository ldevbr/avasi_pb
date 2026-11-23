<?php

namespace App\Notifications\Messages;

use Illuminate\Support\Str;

/**
 * The small Web Push payload read by public/sw.js. Deliberately minimal for
 * the lock screen: the database notification's title and a generic body.
 * url is always a same-origin PATH (never absolute, never "//host"); the
 * service worker refuses anything else.
 */
final class WebPushMessage
{
    public function __construct(
        public readonly string $title,
        public readonly string $url,
        public readonly string $tag,
        public readonly string $type,
        public readonly ?int $entityId = null,
        public readonly ?string $body = null,
    ) {}

    /**
     * Built from the same Filament database message the bell stores, so
     * both channels always describe the same event.
     *
     * @param  array<string, mixed>  $databaseMessage
     */
    public static function fromDatabaseMessage(array $databaseMessage, string $tag, ?int $entityId = null): self
    {
        $url = collect($databaseMessage['actions'] ?? [])->pluck('url')->filter()->first();

        return new self(
            title: Str::limit(strip_tags((string) ($databaseMessage['title'] ?? config('app.name'))), 80),
            url: self::samePath(is_string($url) ? $url : null),
            tag: $tag,
            type: (string) ($databaseMessage['event'] ?? 'notification'),
            entityId: $entityId,
        );
    }

    /**
     * A relative path of this application, or the panel home.
     */
    public static function samePath(?string $url): string
    {
        $fallback = '/painel';

        if (blank($url)) {
            return $fallback;
        }

        $appUrl = rtrim((string) config('app.url'), '/');

        if ($appUrl !== '' && str_starts_with($url, $appUrl.'/')) {
            $url = substr($url, strlen($appUrl));
        }

        return str_starts_with($url, '/') && ! str_starts_with($url, '//') && ! str_contains($url, '\\') ? $url : $fallback;
    }

    /**
     * @return array{title: string, body: string, url: string, tag: string, type: string, entity_id: ?int, icon: string, badge: string}
     */
    public function toArray(): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body ?? __('notifications.push.default_body'),
            'url' => $this->url,
            'tag' => $this->tag,
            'type' => $this->type,
            'entity_id' => $this->entityId,
            'icon' => '/images/pwa/icon-192.png',
            'badge' => '/images/pwa/badge-72.png',
        ];
    }
}
