@php($settings = app(\App\Support\SystemSettingsReader::class))
<link rel="manifest" href="{{ route('manifest') }}">
<meta name="theme-color" content="{{ $settings->primaryColor() }}">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="{{ $settings->siteName() }}">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<link rel="apple-touch-icon" href="{{ asset('images/pwa/apple-touch-icon.png') }}">
