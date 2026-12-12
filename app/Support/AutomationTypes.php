<?php

namespace App\Support;

use App\Contracts\AutomationHandler;
use App\Services\Automations\AdsLibrarySearchHandler;
use InvalidArgumentException;

/**
 * Task types the automation service runs and the handler that applies each
 * answer. A new automation is a type here, a handler and a task in the
 * Python service with the same name.
 */
final class AutomationTypes
{
    public const string ADS_LIBRARY_SEARCH = 'ads_library.search';

    /**
     * @var array<string, class-string<AutomationHandler>>
     */
    private const array HANDLERS = [
        self::ADS_LIBRARY_SEARCH => AdsLibrarySearchHandler::class,
    ];

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return array_keys(self::HANDLERS);
    }

    public static function handler(string $type): AutomationHandler
    {
        $class = self::HANDLERS[$type] ?? throw new InvalidArgumentException("Unknown automation type [{$type}].");

        return app($class);
    }
}
