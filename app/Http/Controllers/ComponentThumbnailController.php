<?php

namespace App\Http\Controllers;

use App\PageBuilder\ComponentRegistry;
use App\Support\CurrentAccount;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * The store thumbnail of a published component (`thumbnail.webp` or
 * `thumbnail-mobile.webp` in its folder). The URL carries the file date, so
 * the browser may keep it for a long time.
 */
class ComponentThumbnailController extends Controller
{
    public function __invoke(Request $request, string $component, string $device, ComponentRegistry $registry, CurrentAccount $currentAccount): BinaryFileResponse
    {
        abort_unless($request->user()?->can('components.view') && $currentAccount->get() !== null, 403);

        $path = $registry->find($component)?->thumbnails[$device] ?? null;

        abort_if($path === null, 404);

        return response()->file($path, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, max-age=31536000, immutable',
        ]);
    }
}
