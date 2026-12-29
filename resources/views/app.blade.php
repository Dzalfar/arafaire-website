@php
    $siteMeta = \App\Support\SiteMetadata::forRequest(request());
    $siteJsonLd = \App\Support\SiteMetadata::jsonLd(request());
    $isPrivateRoute = Request::is('admin*') || Request::is('portal*') || Request::is('biodata*');
    $siteFallback = $isPrivateRoute ? null : \App\Support\SiteMetadata::fallbackSections(request());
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
            <meta property="og:type" content="website">
            <meta property="og:site_name" content="{{ \App\Support\SiteMetadata::ORG_NAME }}">
            <meta property="og:title" content="{{ $siteMeta['title'] }}">
            <meta property="og:description" content="{{ $siteMeta['description'] }}">
            <meta property="og:url" content="{{ $siteMeta['canonical'] }}">
            <meta property="og:image" content="{{ \App\Support\SiteMetadata::BASE_URL }}/images/logo/logo-arafaire.png">
            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="{{ $siteMeta['title'] }}">
            <meta name="twitter:description" content="{{ $siteMeta['description'] }}">
            <meta name="twitter:image" content="{{ \App\Support\SiteMetadata::BASE_URL }}/images/logo/logo-arafaire.png">
            <script type="application/ld+json">{!! json_encode($siteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
        
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" type="image/png" sizes="48x48" href="/images/favicons/favicon-48x48.png">
        <link rel="icon" type="image/png" sizes="192x192" href="/images/favicons/favicon-192x192.png">
        <link rel="apple-touch-icon" sizes="180x180" href="/images/favicons/apple-touch-icon-180x180.png">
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
                    <p>{{ $siteFallback['intro'] ?? $siteMeta['description'] }}</p>

                    @if(!empty($siteFallback['links']))
                        <section>
                            <h2>Recruitment Service Categories in Brunei</h2>
                            <ul>
                                @foreach($siteFallback['links'] as $svcLink)
                                    <li>
                                        <a href="{{ $svcLink['href'] }}">{{ $svcLink['label'] }}</a> — {{ $svcLink['desc'] }}
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if(!empty($siteFallback['sections']))
                        @foreach($siteFallback['sections'] as $sec)
                            <section>
                                <h2>{{ $sec['heading'] }}</h2>
                                <ul>
                                    @foreach($sec['items'] as $secItem)
                                        <li>{{ $secItem }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endforeach
                    @endif

                    @if(!empty($siteFallback['faqs']))
                        <section>
                            <h2>Frequently Asked Questions</h2>
                            @foreach($siteFallback['faqs'] as $faq)
                                <h3>{{ $faq['q'] }}</h3>
                                <p>{{ $faq['a'] }}</p>
                            @endforeach
                        </section>
                    @endif

                    <nav aria-label="Primary">
                        <a href="/">Home</a>
                        <a href="/tentang-kami">About Us</a>
                        <a href="/layanan">Services</a>
                        <a href="/layanan/domestic-helpers">Domestic Helpers in Brunei</a>
                        <a href="/layanan/caregivers">Caregivers &amp; Elderly Care</a>
                        <a href="/layanan/drivers">Drivers in Brunei</a>
                        <a href="/layanan/hospitality-staff">Hospitality Staff</a>
                        <a href="/lowongan">Available Jobs</a>
                        <a href="/panduan">Guide</a>
                        <a href="/enquiry">Request a Recruitment Consultation</a>
                        <a href="/terms">Terms of Service</a>
                        <a href="/privacy">Privacy Policy</a>
                    </nav>
                    <p>
                        {{ \App\Support\SiteMetadata::ORG_NAME }} |
                        License No.: {{ \App\Support\SiteMetadata::LICENSE_NO }} |
                        Address: {{ \App\Support\SiteMetadata::ADDRESS }} |
                        Hours: {{ \App\Support\SiteMetadata::HOURS }} |
                        Email: <a href="mailto:{{ \App\Support\SiteMetadata::EMAIL }}">{{ \App\Support\SiteMetadata::EMAIL }}</a> |
                        Phone: <a href="tel:{{ \App\Support\SiteMetadata::PHONE }}">{{ \App\Support\SiteMetadata::PHONE }}</a>
                    </p>
                </main>
            @endif
        </div>
    </body>
</html>
