<?php

namespace App\Http\Controllers;

use App\Models\FileEntry;
use App\Support\FileEntryName;
use App\Support\FileTypeRules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShowMediaController extends Controller
{
    /**
     * Streams a private media through Laravel. Inline display is limited to
     * safe types; everything else (SVG, HTML...) is forced to download.
     */
    public function __invoke(Request $request, Media $media): StreamedResponse
    {
        Gate::authorize('view', $media->model);

        $inline = $request->integer('inline') === 1 && FileTypeRules::canPreviewInline($media->mime_type);
        $name = FileEntryName::sanitize($media->model instanceof FileEntry ? $media->model->name : $media->file_name);
        $disk = Storage::disk($media->disk);
        $path = $media->getPathRelativeToRoot();

        return $disk->response($path, $name, [
            'Content-Type' => $media->mime_type ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ], $inline ? 'inline' : 'attachment');
    }
}
