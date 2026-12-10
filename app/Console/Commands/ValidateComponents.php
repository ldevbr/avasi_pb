<?php

namespace App\Console\Commands;

use App\Actions\ValidateComponentFolder;
use App\PageBuilder\ComponentRegistry;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Validates component folders (schema, translations, Blade and a render with
 * the default content) and fails when any of them has a problem. The
 * component operator runs it on what it writes; `--json` is for it.
 */
#[Signature('components:validate
    {path? : The components folder (default), a category folder or one component folder}
    {--json : Print the result as JSON}')]
#[Description('Validate page builder components: schema, translations, Blade and a render with the default content')]
class ValidateComponents extends Command
{
    public function handle(ComponentRegistry $registry, ValidateComponentFolder $validate): int
    {
        $path = $this->resolvePath($this->argument('path') ?? $registry->path());
        $folders = $this->folders($path, $registry->path());

        if ($folders === null) {
            $this->error(__('components.commands.errors.outside_root', ['root' => $registry->path()]));

            return self::FAILURE;
        }

        if ($folders === []) {
            $this->error(__('components.commands.nothing_found', ['path' => $path]));

            return self::FAILURE;
        }

        $results = [];

        foreach ($folders as $folder) {
            $results[] = [
                'key' => basename(dirname($folder)).'.'.basename($folder),
                'path' => $folder,
                'errors' => $validate->handle($folder),
            ];
        }

        $invalid = count(array_filter($results, fn (array $result): bool => $result['errors'] !== []));

        if ($this->option('json')) {
            $this->line((string) json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        } else {
            $this->report($results);
            $this->newLine();
            $this->line(__('components.commands.summary', ['valid' => count($results) - $invalid, 'invalid' => $invalid]));
        }

        return $invalid === 0 ? self::SUCCESS : self::FAILURE;
    }

    /**
     * @param  list<array{key: string, path: string, errors: list<string>}>  $results
     */
    private function report(array $results): void
    {
        foreach ($results as $result) {
            $this->components->twoColumnDetail(
                $result['key'],
                $result['errors'] === [] ? '<fg=green>'.__('components.commands.valid').'</>' : '<fg=red>'.__('components.commands.invalid').'</>',
            );

            foreach ($result['errors'] as $error) {
                $this->line("  <fg=red>•</> {$error}");
            }
        }
    }

    private function resolvePath(string $path): string
    {
        $path = str_starts_with($path, '/') ? $path : base_path($path);

        return rtrim(realpath($path) ?: $path, '/');
    }

    /**
     * Component folders under `$path`, or null when `$path` is not the
     * components folder, one of its categories or one of its components.
     *
     * @return list<string>|null
     */
    private function folders(string $path, string $root): ?array
    {
        $root = realpath($root) ?: $root;

        $folders = match ($root) {
            $path => glob("{$path}/*/*", GLOB_ONLYDIR),
            dirname($path) => glob("{$path}/*", GLOB_ONLYDIR),
            dirname($path, 2) => [$path],
            default => null,
        };

        return $folders === null ? null : array_values($folders ?: []);
    }
}
