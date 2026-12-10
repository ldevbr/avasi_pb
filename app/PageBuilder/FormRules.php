<?php

namespace App\PageBuilder;

/**
 * Evaluates the IF/THEN rules of a form against a submission. Every
 * matching enabled rule applies its actions; the first "block" decides the
 * message. The browser runs the same rules to anticipate them, but only
 * this server evaluation counts.
 */
final class FormRules
{
    /**
     * @param  list<array<string, mixed>>  $rules
     * @param  array<string, mixed>  $values  field key => value
     * @param  array<string, string>  $utm  utm_* => value
     * @return array{blocked: bool, message: string|null, rule: int|null, skip_integrations: bool, tags: list<string>, redirect: string|null, hidden: list<string>, required: list<string>}
     */
    public static function evaluate(array $rules, array $values, array $utm): array
    {
        $outcome = ['blocked' => false, 'message' => null, 'rule' => null, 'skip_integrations' => false, 'tags' => [], 'redirect' => null, 'hidden' => [], 'required' => []];

        foreach ($rules as $index => $rule) {
            if (! ($rule['enabled'] ?? true) || ! self::matches($rule, $values, $utm)) {
                continue;
            }

            foreach ($rule['actions'] ?? [] as $action) {
                $value = (string) ($action['value'] ?? '');

                switch ($action['type'] ?? null) {
                    case 'block':
                        if (! $outcome['blocked']) {
                            $outcome['blocked'] = true;
                            $outcome['message'] = $value !== '' ? $value : null;
                            $outcome['rule'] = $index + 1;
                        }
                        break;
                    case 'skip_integrations':
                        $outcome['skip_integrations'] = true;
                        break;
                    case 'add_tag':
                        $outcome['tags'][] = $value;
                        break;
                    case 'redirect':
                        $outcome['redirect'] ??= $value;
                        break;
                    case 'hide_field':
                        $outcome['hidden'][] = $value;
                        break;
                    case 'require_field':
                        $outcome['required'][] = $value;
                        break;
                }
            }
        }

        $outcome['tags'] = array_values(array_unique($outcome['tags']));

        return $outcome;
    }

    /**
     * @param  array<string, mixed>  $rule
     * @param  array<string, mixed>  $values
     * @param  array<string, string>  $utm
     */
    private static function matches(array $rule, array $values, array $utm): bool
    {
        $results = array_map(function (array $condition) use ($values, $utm): bool {
            [$kind, $name] = array_pad(explode(':', (string) ($condition['source'] ?? ''), 2), 2, '');
            $actual = $kind === 'utm' ? ($utm[$name] ?? null) : ($values[$name] ?? null);

            return Conditions::compare($actual, (string) ($condition['operator'] ?? ''), (string) ($condition['value'] ?? ''));
        }, $rule['conditions'] ?? []);

        if ($results === []) {
            return false;
        }

        return ($rule['match'] ?? 'all') === 'any' ? in_array(true, $results, true) : ! in_array(false, $results, true);
    }
}
