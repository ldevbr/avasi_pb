<?php

namespace App\Actions;

use Illuminate\Validation\ValidationException;

/**
 * Validation shared by the context Actions.
 */
final class ContextRules
{
    public static function name(string $name): string
    {
        $name = trim($name);

        if ($name === '' || mb_strlen($name) > 120) {
            throw ValidationException::withMessages(['name' => __('contexts.validation.name')]);
        }

        return $name;
    }
}
