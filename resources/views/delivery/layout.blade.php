<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @if ($noindex ?? false)
        <meta name="robots" content="noindex">
    @endif
    <title>{{ $title }}</title>
    <style>
        :root { color-scheme: light dark; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; box-sizing: border-box;
               font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: #f8fafc; color: #0f172a; }
        main { max-width: 32rem; text-align: center; }
        h1 { margin: 0 0 .75rem; font-size: 1.75rem; line-height: 1.2; }
        p { margin: 0; color: #475569; line-height: 1.6; }
        .code { margin-bottom: .5rem; font-size: .875rem; font-weight: 600; letter-spacing: .08em; color: #64748b; }
        @media (prefers-color-scheme: dark) {
            body { background: #0f172a; color: #f1f5f9; }
            p { color: #cbd5e1; }
            .code { color: #94a3b8; }
        }
    </style>
</head>
<body>
    <main>
        @yield('content')
    </main>
</body>
</html>
