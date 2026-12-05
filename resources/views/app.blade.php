<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @if(Request::is('portal*') || Request::is('biodata*'))
            <meta name="robots" content="noindex, nofollow">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        
        <link rel="shortcut icon" href="/images/favicons/favicon.png?v=2">
        <link rel="icon" type="image/png" sizes="192x192" href="/images/favicons/favicon-192x192.png?v=2">
        <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon-180x180.png?v=2">
        <!-- Scripts -->
        {{-- @routes --}}
        @if(Request::segment(1) == 'admin')
            @vite(['resources/js/admin.js','resources/styles/app.scss'])
        @else
            @vite(['resources/js/app.js','resources/styles/app.scss'])
        @endif
        @routes
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
