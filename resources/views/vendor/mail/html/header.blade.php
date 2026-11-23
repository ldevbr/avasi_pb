@props(['url'])
@php($settings = app(\App\Support\SystemSettingsReader::class))
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
@if ($settings->logoLightUrl())
<img src="{{ $settings->logoLightUrl() }}" class="logo" alt="{{ $settings->siteName() }}">
@else
{{ $settings->siteName() }}
@endif
</a>
</td>
</tr>
