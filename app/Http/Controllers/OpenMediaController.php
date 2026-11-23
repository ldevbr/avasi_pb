<?php

namespace App\Http\Controllers;

use App\Support\MediaUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class OpenMediaController extends Controller
{
    /**
     * Authorizes the media and redirects to a freshly signed URL, so links
     * rendered long ago never expire.
     */
    public function __invoke(Request $request, Media $media): RedirectResponse
    {
        Gate::authorize('view', $media->model);

        return redirect()->to(MediaUrl::for($media, $request->integer('inline') === 1));
    }
}
