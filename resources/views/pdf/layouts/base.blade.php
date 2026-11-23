@php
    $settings = app(\App\Support\SystemSettingsReader::class);
    $brandColor = $settings->primaryColor();
    $logo = $settings->logoLightUrl();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>@yield('title', $settings->siteName())</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #27272a; }
        .brand-header { border-bottom: 3px solid {{ $brandColor }}; padding-bottom: 8px; margin-bottom: 16px; }
        .brand-header img { max-height: 48px; }
        .brand-name { font-size: 18px; font-weight: bold; color: {{ $brandColor }}; }
        .generated-at { font-size: 10px; color: #71717a; margin-top: 4px; }
        h1, h2, h3 { color: {{ $brandColor }}; }
        table { width: 100%; border-collapse: collapse; }
        th { background: {{ $brandColor }}; color: #fff; text-align: left; padding: 6px; }
        td { padding: 6px; border-bottom: 1px solid #e4e4e7; }
    </style>
</head>
<body>
    <div class="brand-header">
        @if ($logo)
            <img src="{{ $logo }}" alt="{{ $settings->siteName() }}">
        @endif
        <div class="brand-name">{{ $settings->siteName() }}</div>
        <div class="generated-at">{{ __('pdf.generated_at', ['date' => now($settings->timezone())->format(__('common.datetime_format'))]) }}</div>
    </div>

    @yield('content')
</body>
</html>
