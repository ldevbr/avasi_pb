<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\PageBuilder\ComponentRegistry;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use App\PageBuilder\Theme;
use Illuminate\Http\Response;

/**
 * A component, published or in review, with its default content on the
 * neutral theme: the page the component operator screenshots for the store
 * thumbnails. Reached only through the signed links of
 * `components:preview-urls` (no login); the browser width decides between
 * the desktop and the mobile layout.
 */
class ComponentSnapshotController extends Controller
{
    public function __invoke(string $component, ComponentRegistry $registry, PageRenderer $renderer): Response
    {
        $definition = $registry->findIncludingReview($component);

        abort_if($definition === null, 404);

        $site = new Site(['name' => $definition->label()]);
        $html = $renderer->renderComponentDocument($definition, $site, new RenderContext($site), Theme::neutral());

        return response($html)->header('X-Robots-Tag', 'noindex');
    }
}
