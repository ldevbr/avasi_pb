<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\PageBuilder\BlockData;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use App\Support\CurrentAccount;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * A component with its default content, for the store thumbnails and
 * "Pré-visualizar". Uses the theme of `?site=` (one of the user's sites)
 * or the default theme.
 */
class ComponentPreviewController extends Controller
{
    public function __invoke(Request $request, string $component, ComponentRegistry $registry, PageRenderer $renderer, CurrentAccount $currentAccount): Response
    {
        abort_unless($request->user()?->can('components.view') && $currentAccount->get() !== null, 403);

        $definition = $registry->find($component);

        abort_if($definition === null, 404);

        $site = $request->filled('site')
            ? Site::query()->findOrFail($request->integer('site'))
            : new Site(['name' => $currentAccount->get()->name]);

        $html = $renderer->renderDocument($site, null, [BlockData::create($definition)], new RenderContext($site), noindex: true);

        return response($html)->header('X-Robots-Tag', 'noindex');
    }
}
