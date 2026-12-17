<?php

namespace App\PageBuilder;

use App\Models\Page;
use App\Models\Site;
use Illuminate\Support\Facades\Log;

/**
 * Turns the blocks of a version into HTML: each block inside its wrapper
 * (anchor id, spacing, visibility, color variables), then the full document
 * with the site theme. Blocks of unknown components are skipped and logged.
 */
final class PageRenderer
{
    public function __construct(private readonly ComponentRegistry $registry) {}

    /**
     * @param  list<array<string, mixed>>  $blocks
     */
    public function renderBlocks(array $blocks, RenderContext $context): string
    {
        $html = '';

        foreach ($blocks as $block) {
            if ($block['hidden'] ?? false) {
                continue;
            }

            $component = $this->registry->find((string) ($block['component'] ?? ''));

            if ($component === null) {
                Log::warning('page-builder.unknown-component', ['component' => (string) ($block['component'] ?? ''), 'block' => (string) ($block['id'] ?? '')]);

                continue;
            }

            $html .= $this->renderBlock($component, BlockData::normalize($component, $block), $context);
        }

        return $html;
    }

    /**
     * @param  array<string, mixed>  $block
     */
    public function renderBlock(ComponentDefinition $component, array $block, RenderContext $context): string
    {
        return view('page-builder.block', [
            'component' => $component,
            'block' => $block,
            'variables' => BlockData::cssVariables($component, $block),
            'pb' => $context,
        ])->render();
    }

    /**
     * A complete HTML document of `$blocks` on `$site`.
     *
     * @param  list<array<string, mixed>>  $blocks
     */
    public function renderDocument(Site $site, ?Page $page, array $blocks, RenderContext $context, bool $noindex = false, ?string $selectedBlockId = null): string
    {
        return $this->document($site, $page, $this->renderBlocks($blocks, $context), $context, $site->theme(), $noindex, $selectedBlockId);
    }

    /**
     * A document with one block of `$component` and its default content on
     * `$theme`. Unlike `renderDocument()` it also renders components in
     * review (signed screenshots of the component operator).
     */
    public function renderComponentDocument(ComponentDefinition $component, Site $site, RenderContext $context, Theme $theme): string
    {
        return $this->renderComponentsDocument([[$component, BlockData::create($component)]], $site, $context, $theme);
    }

    /**
     * A document with several components (published or in review), each
     * with its block, in order: the local test page of the catalog.
     *
     * @param  list<array{ComponentDefinition, array<string, mixed>}>  $blocks
     */
    public function renderComponentsDocument(array $blocks, Site $site, RenderContext $context, Theme $theme): string
    {
        $body = implode('', array_map(fn (array $pair): string => $this->renderBlock($pair[0], $pair[1], $context), $blocks));

        return $this->document($site, null, $body, $context, $theme, noindex: true);
    }

    private function document(Site $site, ?Page $page, string $body, RenderContext $context, Theme $theme, bool $noindex = false, ?string $selectedBlockId = null): string
    {
        return view('page-builder.document', [
            'site' => $site,
            'page' => $page,
            'theme' => $theme,
            'body' => $body,
            'formsScript' => $context->usesForms() && ! $context->editor,
            'noindex' => $noindex || ($page?->noindex ?? false),
            'editor' => $context->editor,
            'selectedBlockId' => $selectedBlockId,
        ])->render();
    }
}
