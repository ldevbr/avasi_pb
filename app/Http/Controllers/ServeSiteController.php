<?php

namespace App\Http\Controllers;

use App\Actions\ResolveSiteDomain;
use App\Enums\DomainRole;
use App\Enums\PageDeliveryMode;
use App\Models\Domain;
use App\Models\Page;
use App\PageBuilder\PageStats;
use App\PageBuilder\PageVariantResolver;
use App\PageBuilder\PublishedPages;
use App\PageBuilder\VariantChooser;
use App\Support\CurrentAccount;
use App\Support\PagePath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use function Illuminate\Support\defer;

/**
 * Serves customer sites on every host that is not the platform's own.
 * Unknown, unverified or archived → generic 404. Redirect domains answer
 * with a 301 to the primary domain. `/` is the home page; the home page's
 * own path redirects to `/` when the requested page qualifies. The delivery
 * profile can select another page before VariantChooser picks a published
 * version (sticky cookie, rules, A/B). Each human visit is counted. A site
 * whose home is not published yet shows an "under construction" page.
 */
class ServeSiteController extends Controller
{
    public function __invoke(
        Request $request,
        ResolveSiteDomain $resolveSiteDomain,
        CurrentAccount $currentAccount,
        PublishedPages $publishedPages,
        VariantChooser $variantChooser,
        PageVariantResolver $pageVariantResolver,
    ): Response|RedirectResponse {
        $domain = $resolveSiteDomain->handle($request->getHost());

        abort_if($domain === null, 404);

        $currentAccount->set($domain->account);

        if ($domain->role === DomainRole::Redirect) {
            $primary = $domain->site->primaryDomain;

            abort_if($primary === null || ! $primary->isActive(), 404);

            return redirect()->away($primary->url($request->getRequestUri()), 301);
        }

        $path = PagePath::normalize($request->path()) ?? '/';
        $pages = $domain->site->pages();

        $requestedPage = $path === '/'
            ? $pages->where('is_home', true)->first()
            : $pages->where('path', $path)->first();
        $delivery = $requestedPage === null ? null : $pageVariantResolver->delivery($domain, $requestedPage, $request);

        abort_if($requestedPage !== null && $delivery === null, 404);

        $page = $delivery['page'] ?? null;
        $variantId = $delivery['variant_id'] ?? null;

        if ($page === $requestedPage && $page?->is_home && $path !== '/') {
            $query = $request->getQueryString();

            return redirect()->away($domain->url('/'.($query ? '?'.$query : '')), 301);
        }

        $choice = $page === null || $variantId !== null ? null : $variantChooser->choose(
            $page,
            VariantChooser::contextFrom($request),
            $request->cookie(VariantChooser::cookieName($page)) !== null ? (int) $request->cookie(VariantChooser::cookieName($page)) : null,
        );
        $variant = $variantId === null
            ? ($choice['variant'] ?? null)
            : $page->deliverableVariants()->with('publishedVersion')->find($variantId);

        abort_if($variantId !== null && $variant === null, 404);
        $html = $variant === null ? null : $publishedPages->html($domain, $page, $variant, $request->root());

        if ($html === null) {
            abort_unless($path === '/' && $page === $requestedPage, 404);

            return $this->noindex($domain, null, response()->view('delivery.under-construction', [
                'siteName' => $domain->site->name,
                'noindex' => $domain->isTemporary(),
            ]));
        }

        $response = response($html);

        if ($requestedPage->delivery_profile_id !== null || $domain->delivery_profile_id !== null) {
            $response->headers->set('Cache-Control', 'private, no-store');
        }

        if ($choice !== null && $choice['reason'] !== 'rule'
            && $page->delivery_mode !== PageDeliveryMode::Single && $page->sticky_days > 0) {
            $response->cookie(VariantChooser::cookieName($page), (string) $variant->id, $page->sticky_days * 24 * 60);
        }

        if (! PageStats::isBot($request->userAgent())) {
            $variantId = $variant->id;
            defer(fn () => PageStats::recordVisit($variantId));
        }

        return $this->noindex($domain, $page, $response);
    }

    private function noindex(Domain $domain, ?Page $page, Response $response): Response
    {
        if ($domain->isTemporary() || ($page?->noindex ?? false)) {
            $response->header('X-Robots-Tag', 'noindex');
        }

        return $response;
    }
}
