<?php

namespace App\Console\Commands;

use App\PageBuilder\ComponentRegistry;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\URL;

/**
 * Prints signed links of the neutral preview (published components and the
 * ones in review), as JSON `{key: url}`, for the screenshots of the
 * component operator.
 */
#[Signature('components:preview-urls
    {components?* : Component keys (category.name); every component when empty}
    {--minutes=60 : How long the links stay valid}')]
#[Description('Print signed links of the neutral component preview as JSON (component operator screenshots)')]
class ComponentPreviewUrls extends Command
{
    public function handle(ComponentRegistry $registry): int
    {
        $keys = $this->argument('components') ?: array_keys($registry->allIncludingReview());
        $expiresAt = now()->addMinutes(max(1, (int) $this->option('minutes')));
        $urls = [];

        foreach ($keys as $key) {
            if ($registry->findIncludingReview($key) === null) {
                $this->error(__('components.commands.unknown_component', ['key' => $key]));

                return self::FAILURE;
            }

            $urls[$key] = URL::temporarySignedRoute('components.snapshot', $expiresAt, ['component' => $key]);
        }

        $this->line((string) json_encode($urls, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }
}
