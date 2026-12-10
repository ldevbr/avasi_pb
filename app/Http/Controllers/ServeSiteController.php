<?php

namespace App\Http\Controllers;

use App\Actions\ResolveSiteDomain;
use App\Enums\DomainRole;
use App\Enums\PageDeliveryMode;
use App\Models\Domain;
use App\Models\Page;
use App\PageBuilder\PageStats;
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
 * own path redirects to `/`. The variant comes from VariantChooser (sticky
 * cookie, rules, A/B); only published versions are ever served, and each
 * human visit is counted. A site whose home is not published yet shows an
 * "under construction" page.
 */
class ServeSiteController extends Controller
{
    public function __invoke(
        Request $request,
        ResolveSiteDomain $resolveSiteDomain,
        CurrentAccount $currentAccount,
        PublishedPages $publishedPages,
        VariantChooser $variantChooser,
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

        $page = $path === '/'
            ? $pages->where('is_home', true)->first()
            : $pages->where('path', $path)->first();

        if ($page?->is_home && $path !== '/') {
            $query = $request->getQueryString();

            return redirect()->away($domain->url('/'.($query ? '?'.$query : '')), 301);
        }

        $choice = $page === null ? null : $variantChooser->choose(
            $page,
            VariantChooser::contextFrom($request),
            $request->cookie(VariantChooser::cookieName($page)) !== null ? (int) $request->cookie(VariantChooser::cookieName($page)) : null,
        );
        $variant = $choice['variant'] ?? null;
        $html = $variant === null ? null : $publishedPages->html($domain, $page, $variant, $request->root());

        if ($html === null) {
            abort_unless($path === '/', 404);

            return $this->noindex($domain, null, response()->view('delivery.under-construction', [
                'siteName' => $domain->site->name,
                'noindex' => $domain->isTemporary(),
            ]));
        }

        $response = response($html);

        if ($page->delivery_mode !== PageDeliveryMode::Single && $page->sticky_days > 0) {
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
