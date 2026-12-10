<?php

namespace App\Actions;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * CSV of leads: fixed columns plus one column per submitted field. Values
 * starting with = + - @ are prefixed with a quote so spreadsheets never
 * run them as formulas.
 */
class ExportLeads
{
    /**
     * @param  Builder<Lead>  $query
     */
    public function handle(Builder $query): StreamedResponse
    {
        $leads = $query->with(['site', 'form', 'page', 'variant'])->oldest('id')->get();
        $keys = $leads->flatMap(fn (Lead $lead): array => array_keys($lead->data ?? []))->unique()->values()->all();

        return response()->streamDownload(function () use ($leads, $keys): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                __('leads.fields.received_at'), __('leads.fields.status'), __('leads.fields.site'), __('leads.fields.form'),
                __('leads.fields.page'), __('leads.fields.variant'), __('leads.fields.tags'), 'utm_source', 'utm_medium', 'utm_campaign', ...$keys,
            ]);

            foreach ($leads as $lead) {
                $row = [
                    $lead->created_at?->toDateTimeString(), $lead->status->label(), $lead->site?->name, $lead->form?->name,
                    $lead->page?->publicPath(), $lead->variant?->key, implode(', ', $lead->tags ?? []),
                    $lead->utm['utm_source'] ?? null, $lead->utm['utm_medium'] ?? null, $lead->utm['utm_campaign'] ?? null,
                    ...array_map(fn (string $key): mixed => is_array($lead->data[$key] ?? null) ? implode(', ', $lead->data[$key]) : ($lead->data[$key] ?? null), $keys),
                ];

                fputcsv($out, array_map(fn (mixed $value): string => self::safe($value), $row));
            }

            fclose($out);
        }, 'leads-'.now()->format('Y-m-d-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private static function safe(mixed $value): string
    {
        $value = is_bool($value) ? ($value ? '1' : '0') : (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}
