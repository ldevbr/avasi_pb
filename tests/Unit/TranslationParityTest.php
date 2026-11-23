<?php

namespace Tests\Unit;

use Illuminate\Support\Arr;
use PHPUnit\Framework\TestCase;

class TranslationParityTest extends TestCase
{
    /**
     * Files published by the framework translation package, not authored by the kit.
     *
     * @var list<string>
     */
    private const array VENDOR_FILES = [
        'auth.php',
        'pagination.php',
        'passwords.php',
        'validation.php',
        'actions.php',
        'http-statuses.php',
    ];

    public function test_kit_translation_files_have_the_same_keys_in_every_locale(): void
    {
        $langPath = dirname(__DIR__, 2).'/lang';
        $files = array_map('basename', glob($langPath.'/pt_BR/*.php') ?: []);
        $files = array_values(array_diff($files, self::VENDOR_FILES));

        $this->assertNotEmpty($files, 'No kit translation files found in lang/pt_BR.');

        $problems = [];

        foreach ($files as $file) {
            $source = array_keys(Arr::dot(require $langPath.'/pt_BR/'.$file));

            foreach (['en', 'es'] as $locale) {
                $path = $langPath.'/'.$locale.'/'.$file;

                if (! is_file($path)) {
                    $problems[] = "{$locale}/{$file}: file is missing";

                    continue;
                }

                $keys = array_keys(Arr::dot(require $path));

                $missing = array_diff($source, $keys);
                $extra = array_diff($keys, $source);

                if ($missing !== []) {
                    $problems[] = "{$locale}/{$file}: missing keys ".implode(', ', $missing);
                }

                if ($extra !== []) {
                    $problems[] = "{$locale}/{$file}: extra keys ".implode(', ', $extra);
                }
            }
        }

        $this->assertSame([], $problems, implode(PHP_EOL, $problems));
    }
}
