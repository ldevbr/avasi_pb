<?php

namespace App\PageBuilder;

use App\Enums\PageDeliveryMode;
use App\Enums\PageVariantStatus;
use App\Models\Page;
use App\Models\PageVariant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Decides which variant a visitor gets. Only variants with a published
 * version and not paused can be served. Single: variant A. A/B: weighted
 * draw among active variants. Rules + A/B: delivery rules in order, the
 * first match decides; otherwise the A/B draw. A visitor keeps the variant
 * stored in their cookie while it can still be served.
 */
final class VariantChooser
{
    /**
     * Sources a delivery rule condition can read.
     *
     * @var list<string>
     */
    public const array SOURCES = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'device', 'referrer'];

    public static function cookieName(Page $page): string
    {
        return 'pb_v_'.$page->id;
    }

    /**
     * What delivery rules can see of a request.
     *
     * @return array<string, string>
     */
    public static function contextFrom(Request $request): array
    {
        $context = [];

        foreach (FormSchema::UTM_PARAMETERS as $utm) {
            $context[$utm] = mb_substr((string) $request->query($utm, ''), 0, 120);
        }

        $context['device'] = preg_match('/Mobi|Android|iPhone|iPad|iPod/i', (string) $request->userAgent()) === 1 ? 'mobile' : 'desktop';
        $context['referrer'] = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);

        return $context;
    }

    /**
     * @param  array<string, string>  $context
     * @param  (Closure(int, int): int)|null  $random  random_int replacement (tests)
     * @return array{variant: PageVariant|null, reason: string, rule: int|null}
     */
    public function choose(Page $page, array $context, ?int $stickyVariantId = null, ?Closure $random = null): array
    {
        /** @var Collection<int, PageVariant> $eligible */
        $eligible = $page->variants()
            ->with('publishedVersion')
            ->where('status', '!=', PageVariantStatus::Paused)
            ->get()
            ->filter(fn (PageVariant $variant): bool => $variant->publishedVersion !== null)
            ->values();

        if ($eligible->isEmpty()) {
            return ['variant' => null, 'reason' => 'none', 'rule' => null];
        }

        if ($page->delivery_mode === PageDeliveryMode::Single) {
            return ['variant' => $eligible->first(), 'reason' => 'single', 'rule' => null];
        }

        if ($stickyVariantId !== null && ($sticky = $eligible->firstWhere('id', $stickyVariantId)) !== null) {
            return ['variant' => $sticky, 'reason' => 'sticky', 'rule' => null];
        }

        if ($page->delivery_mode === PageDeliveryMode::RulesAb) {
            foreach (array_values($page->delivery_rules ?? []) as $index => $rule) {
                $target = $eligible->firstWhere('id', (int) ($rule['variant_id'] ?? 0));

                if ($target !== null && self::matches($rule, $context)) {
                    return ['variant' => $target, 'reason' => 'rule', 'rule' => $index + 1];
                }
            }
        }

        $pool = $eligible->filter(fn (PageVariant $variant): bool => $variant->status === PageVariantStatus::Active)->values();
        $total = (int) $pool->sum('weight');

        if ($pool->isEmpty() || $total <= 0) {
            return ['variant' => $pool->first() ?? $eligible->first(), 'reason' => 'ab', 'rule' => null];
        }

        $ticket = ($random ?? random_int(...))(1, $total);

        foreach ($pool as $variant) {
            $ticket -= $variant->weight;

            if ($ticket <= 0) {
                return ['variant' => $variant, 'reason' => 'ab', 'rule' => null];
            }
        }

        return ['variant' => $pool->last(), 'reason' => 'ab', 'rule' => null];
    }

    /**
     * @param  array<string, mixed>  $rule
     * @param  array<string, string>  $context
     */
    public static function matches(array $rule, array $context): bool
    {
        $results = array_map(
            fn (array $condition): bool => Conditions::compare($context[$condition['source'] ?? ''] ?? '', (string) ($condition['operator'] ?? ''), (string) ($condition['value'] ?? '')),
            $rule['conditions'] ?? [],
        );

        if ($results === []) {
            return false;
        }

        return ($rule['match'] ?? 'all') === 'any' ? in_array(true, $results, true) : ! in_array(false, $results, true);
    }
}
