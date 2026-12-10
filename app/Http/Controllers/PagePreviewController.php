<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\PageBuilder\PageRenderer;
use App\PageBuilder\RenderContext;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * The working version (draft, else published) of a page, for the editor
 * preview frame (`?editor=1`: click to select blocks) and "Pré-visualizar".
 * Only on the panel host, for users who can view the page.
 */
class PagePreviewController extends Controller
{
    public function __invoke(Request $request, Page $page, PageRenderer $renderer): Response
    {
        abort_unless($request->user()?->can('view', $page), 403);

        $variant = $page->variants()->whereKey($request->integer('variant'))->first() ?? $page->mainVariant;
        $editor = $request->boolean('editor');

        $html = $renderer->renderDocument(
            $page->site,
            $page,
            $variant?->workingBlocks() ?? [],
            RenderContext::forSite($page->site, editor: $editor, page: $page, variant: $variant),
            noindex: true,
            selectedBlockId: $editor ? $request->string('selected')->toString() : null,
        );

        return response($html)->header('X-Robots-Tag', 'noindex');
    }
}
