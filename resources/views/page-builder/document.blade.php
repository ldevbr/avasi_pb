<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $page?->title ?: $site->name }}</title>
    @if (filled($page?->meta_description))
        <meta name="description" content="{{ $page->meta_description }}">
        <meta property="og:description" content="{{ $page->meta_description }}">
    @endif
    <meta property="og:title" content="{{ $page?->title ?: $site->name }}">
    @if ($noindex)
        <meta name="robots" content="noindex">
    @endif
    {{ $theme->fontTags() }}
    @vite('resources/css/site.css')
    <style>{!! $theme->cssVariables() !!}</style>
    @if ($editor)
        @include('page-builder.editor-frame')
    @endif
</head>
<body data-button-style="{{ $theme->buttons }}">
    {!! $body !!}
    @if ($formsScript ?? false)
        @include('page-builder.forms-script')
    @endif
</body>
</html>
