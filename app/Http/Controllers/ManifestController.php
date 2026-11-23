<?php

namespace App\Http\Controllers;

use App\Support\SystemSettingsReader;
use Illuminate\Http\JsonResponse;

/**
 * Web app manifest built from the system settings (name, color, language).
 * Icons are the kit's neutral icons in `public/images/pwa/`.
 */
class ManifestController extends Controller
{
    public function __invoke(SystemSettingsReader $settings): JsonResponse
    {
        $name = $settings->siteName();
        $color = $settings->primaryColor();

        return response()->json(
            [
                'id' => '/painel',
                'name' => $name,
                'short_name' => $name,
                'lang' => str_replace('_', '-', $settings->locale()),
                'start_url' => '/painel',
                'scope' => '/',
                'display' => 'standalone',
                'background_color' => '#ffffff',
                'theme_color' => $color,
                'icons' => [
                    ['src' => '/images/pwa/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                    ['src' => '/images/pwa/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                    ['src' => '/images/pwa/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
                ],
            ],
            headers: ['Content-Type' => 'application/manifest+json'],
            options: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
        );
    }
}
