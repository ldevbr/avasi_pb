<?php

namespace App\Actions;

use App\Models\User;
use App\Settings\SystemSettings;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/**
 * Saves the system settings and records what changed in the audit log
 * (log `settings`, event `updated`).
 *
 * Only known properties are taken from `$data`, so a partial array updates
 * just those keys. File paths are recorded as `changed` instead of their
 * values. Nothing is written when no value changed.
 */
class SaveSystemSettings
{
    /**
     * Value recorded in the audit log in place of a file path.
     */
    public const string FILE_CHANGED_MARKER = 'changed';

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(User $actor, array $data): SystemSettings
    {
        Gate::forUser($actor)->authorize('settings.system.update');

        $settings = app(SystemSettings::class);
        $current = $settings->toArray();

        $incoming = array_map(
            fn (mixed $value): mixed => is_string($value) && trim($value) === '' ? null : $value,
            Arr::only($data, array_keys($current)),
        );

        $changed = array_keys(array_filter(
            $incoming,
            fn (mixed $value, string $property): bool => $value !== $current[$property],
            ARRAY_FILTER_USE_BOTH,
        ));

        if ($changed === []) {
            return $settings;
        }

        DB::transaction(function () use ($settings, $actor, $incoming, $current, $changed): void {
            $settings->fill(Arr::only($incoming, $changed))->save();

            activity('settings')
                ->causedBy($actor)
                ->event('updated')
                ->withProperties(['changed' => $changed])
                ->withChanges($this->attributeChanges($changed, $current, $incoming))
                ->log('updated');
        });

        return $settings;
    }

    /**
     * Old and new values of the changed properties, in the shape the audit
     * page reads. File paths only show that they changed.
     *
     * @param  list<string>  $changed
     * @param  array<string, mixed>  $current
     * @param  array<string, mixed>  $incoming
     * @return array{attributes: array<string, mixed>, old: array<string, mixed>}
     */
    private function attributeChanges(array $changed, array $current, array $incoming): array
    {
        $attributes = [];
        $old = [];

        foreach ($changed as $property) {
            if (in_array($property, SystemSettings::FILE_PROPERTIES, true)) {
                $attributes[$property] = self::FILE_CHANGED_MARKER;

                continue;
            }

            $attributes[$property] = $incoming[$property];
            $old[$property] = $current[$property];
        }

        return ['attributes' => $attributes, 'old' => $old];
    }
}
