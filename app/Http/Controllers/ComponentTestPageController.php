<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentDefinition;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use App\PageBuilder\SampleContent;
use App\PageBuilder\Theme;
use App\Support\CurrentAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Local test page of the catalog: one or more components (published or in
 * review), comma separated in the URL, rendered together and in order on the
 * audit site (`components:audit-site`) with its menus, form and images, so
 * components from different kits can be checked side by side.
 *
 * - `?padrao=1`: default content (placeholders) instead of the filled one;
 * - `?neutro=1`: neutral theme instead of the audit site theme.
 *
 * Only registered in the local environment.
 */
class ComponentTestPageController extends Controller
{
    public function __invoke(Request $request, string $components, ComponentRegistry $registry, PageRenderer $renderer, CurrentAccount $currentAccount): Response
    {
        abort_unless(app()->isLocal(), 404);

        $definitions = array_map(
            fn (string $key): ComponentDefinition => $registry->findIncludingReview(trim($key)) ?? abort(404),
            array_values(array_filter(explode(',', $components))),
        );
        $site = SampleContent::site() ?? abort(404);
        $currentAccount->set(Account::query()->findOrFail($site->account_id));

        $sample = new SampleContent($site);
        $blocks = array_map(
            fn (ComponentDefinition $definition): array => [$definition, $request->boolean('padrao') ? BlockData::create($definition) : $sample->block($definition)],
            $definitions,
        );
        $theme = $request->boolean('neutro') ? Theme::neutral() : $site->theme();

        return response($renderer->renderComponentsDocument($blocks, $site, RenderContext::forSite($site), $theme))
            ->header('X-Robots-Tag', 'noindex');
    }
}
