@php
    $siteMeta = \App\Support\SiteMetadata::forRequest(request());
    $siteJsonLd = \App\Support\SiteMetadata::jsonLd(request());
    $isPrivateRoute = Request::is('admin*') || Request::is('portal*') || Request::is('biodata*');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title inertia>{{ $siteMeta['title'] }}</title>
        <meta name="description" content="{{ $siteMeta['description'] }}" head-key="description">
        <link rel="canonical" href="{{ $siteMeta['canonical'] }}" head-key="canonical">
        @if($isPrivateRoute)
            <meta name="robots" content="noindex, nofollow">
        @else
            <script type="application/ld+json">{!! json_encode($siteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        
        <link rel="shortcut icon" href="/images/favicons/favicon.png?v=2">
        <link rel="icon" type="image/png" sizes="192x192" href="/images/favicons/favicon-192x192.png?v=2">
        <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon-180x180.png?v=2">
        <!-- Scripts -->
        @if(Request::segment(1) == 'admin')
            @vite(['resources/js/admin.js','resources/styles/app.scss'])
        @else
            @vite(['resources/js/app.js','resources/styles/app.scss'])
        @endif
        @routes
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        <div id="app" data-page="{{ json_encode($page) }}">
            @if(!$isPrivateRoute)
                <main>
                    <h1>{{ $siteMeta['h1'] }}</h1>
                    <p>{{ $siteMeta['description'] }}</p>
                    <nav aria-label="Primary">
                        <a href="/">Home</a>
                        <a href="/tentang-kami">About Us</a>
                        <a href="/layanan">Services</a>
                        <a href="/lowongan">Available Jobs</a>
                        <a href="/panduan">Guide</a>
                        <a href="/enquiry">Contact &amp; Enquiry</a>
                        <a href="/terms">Terms of Service</a>
                        <a href="/privacy">Privacy Policy</a>
                    </nav>
                    <p>
                        License No.: {{ \App\Support\SiteMetadata::LICENSE_NO }} |
                        Email: <a href="mailto:{{ \App\Support\SiteMetadata::EMAIL }}">{{ \App\Support\SiteMetadata::EMAIL }}</a> |
                        Phone: <a href="tel:{{ \App\Support\SiteMetadata::PHONE }}">{{ \App\Support\SiteMetadata::PHONE }}</a>
                    </p>
                </main>
            @endif
        </div>
    </body>
</html>
