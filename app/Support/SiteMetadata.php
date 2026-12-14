<?php

namespace App\Support;

use Illuminate\Http\Request;

class SiteMetadata
{
    public const BASE_URL = 'https://arafaire.com';
    public const ORG_NAME = 'Arafaire Employment Agency';
    public const LICENSE_NO = 'PJB/LPA/2026/159';
    public const PHONE = '+6738927926';
    public const EMAIL = 'info@arafaire.com';

    /**
     * Return per-route metadata (title, description, h1, canonical, markdown).
     */
    public static function forRequest(Request $request): array
    {
        $path = '/' . ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $pages = self::pages();
        $meta = $pages[$path] ?? [
            'title' => self::ORG_NAME . ' — Licensed Recruitment Agency in Brunei',
            'description' => 'Arafaire Employment Agency (License No. ' . self::LICENSE_NO . ') connects households and businesses in Brunei Darussalam with verified domestic helpers, caregivers, drivers, and skilled workers.',
            'h1' => self::ORG_NAME,
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => self::BASE_URL . '/'],
            ],
        ];

        $meta['path'] = $path;
        $meta['canonical'] = self::BASE_URL . ($path === '/' ? '/' : $path);

        return $meta;
    }

    /**
     * Return all indexable public pages for sitemap, llms.txt, and meta resolution.
     */
    public static function pages(): array
    {
        return [
            '/' => [
                'title' => 'Arafaire Employment Agency — Connecting Talent in Brunei Darussalam',
                'description' => 'Licensed recruitment agency in Brunei Darussalam (License No. ' . self::LICENSE_NO . ') providing verified domestic helpers, elderly care assistants, drivers, waiters, and skilled workers.',
                'h1' => 'Connecting Talent — Arafaire Employment Agency',
                'priority' => '1.0',
                'changefreq' => 'weekly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                ],
            ],
            '/tentang-kami' => [
                'title' => 'About Us — Arafaire Employment Agency',
                'description' => 'Learn about Arafaire Employment Agency, a licensed Brunei recruitment agency (License No. ' . self::LICENSE_NO . ') established in 2023.',
                'h1' => 'About Arafaire Employment Agency',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'About Us', 'url' => self::BASE_URL . '/tentang-kami'],
                ],
            ],
            '/layanan' => [
                'title' => 'Our Services — Arafaire Employment Agency',
                'description' => 'Comprehensive manpower solutions in Brunei: Domestic Helpers, Baby Sitters & Caregivers, Waiters & Hospitality Staff, and Drivers.',
                'h1' => 'Our Services',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Services', 'url' => self::BASE_URL . '/layanan'],
                ],
            ],
            '/lowongan' => [
                'title' => 'Available Job Categories — Arafaire Employment Agency',
                'description' => 'Browse available job categories and manpower positions managed by Arafaire Employment Agency in Brunei Darussalam.',
                'h1' => 'Available Job Categories',
                'priority' => '0.9',
                'changefreq' => 'daily',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Available Jobs', 'url' => self::BASE_URL . '/lowongan'],
                ],
            ],
            '/panduan' => [
                'title' => 'Guide to Selecting Candidates — Arafaire Employment Agency',
                'description' => '4 easy steps to request Client Portal access, review candidate biodata, shortlist workers, and confirm via WhatsApp.',
                'h1' => 'Guide to Selecting Candidates',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Guide', 'url' => self::BASE_URL . '/panduan'],
                ],
            ],
            '/enquiry' => [
                'title' => 'Contact & Enquiry — Arafaire Employment Agency',
                'description' => 'Submit a recruitment enquiry or contact Arafaire Employment Agency in Kiarong, Brunei Darussalam via WhatsApp, phone, or email.',
                'h1' => 'Consultation & Candidate Catalog Access',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Contact & Enquiry', 'url' => self::BASE_URL . '/enquiry'],
                ],
            ],
            '/terms' => [
                'title' => 'Terms of Service — Arafaire Employment Agency',
                'description' => 'Terms of Service governing recruitment enquiries, candidate shortlisting, Client Portal access, and placement services at Arafaire Employment Agency.',
                'h1' => 'Terms of Service',
                'priority' => '0.4',
                'changefreq' => 'yearly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Terms of Service', 'url' => self::BASE_URL . '/terms'],
                ],
            ],
            '/privacy' => [
                'title' => 'Privacy Policy — Arafaire Employment Agency',
                'description' => 'Privacy Policy explaining how Arafaire Employment Agency collects, protects, and processes client enquiry and candidate data in Brunei Darussalam.',
                'h1' => 'Privacy Policy',
                'priority' => '0.4',
                'changefreq' => 'yearly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Privacy Policy', 'url' => self::BASE_URL . '/privacy'],
                ],
            ],
        ];
    }

    /**
     * Build the JSON-LD @graph structured data for a given request.
     */
    public static function jsonLd(Request $request): array
    {
        $meta = self::forRequest($request);
        $orgId = self::BASE_URL . '/#organization';
        $websiteId = self::BASE_URL . '/#website';

        $breadcrumbItems = [];
        foreach ($meta['breadcrumbs'] as $index => $crumb) {
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => ['EmploymentAgency', 'LocalBusiness', 'Organization'],
                    '@id' => $orgId,
                    'name' => self::ORG_NAME,
                    'url' => self::BASE_URL,
                    'logo' => self::BASE_URL . '/images/logo/logo-arafaire.png',
                    'image' => self::BASE_URL . '/images/company/lobby.jpg',
                    'description' => 'Brunei-based recruitment agency established in 2023 and officially licensed under License No. ' . self::LICENSE_NO . '. Serving households, families, and businesses with verified domestic helpers, elderly care assistants, drivers, waiters, and skilled workers.',
                    'foundingDate' => '2023',
                    'telephone' => self::PHONE,
                    'email' => self::EMAIL,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong',
                        'addressLocality' => 'Bandar Seri Begawan',
                        'addressRegion' => 'Brunei-Muara',
                        'postalCode' => 'BE1318',
                        'addressCountry' => 'BN',
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'telephone' => self::PHONE,
                        'email' => self::EMAIL,
                        'contactType' => 'customer service',
                        'areaServed' => 'BN',
                        'availableLanguage' => ['English', 'Malay', 'Indonesian'],
                    ],
                    'sameAs' => [
                        'https://www.instagram.com/Arafaire_Employment_Agency',
                        'https://www.tiktok.com/search?q=Arafaire%20Employment%20Agency',
                        'https://www.facebook.com/search/top?q=Arafaire%20Employment%20Agency',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $websiteId,
                    'url' => self::BASE_URL,
                    'name' => self::ORG_NAME,
                    'publisher' => ['@id' => $orgId],
                ],
                [
                    '@type' => 'WebPage',
                    '@id' => $meta['canonical'] . '#webpage',
                    'url' => $meta['canonical'],
                    'name' => $meta['title'],
                    'description' => $meta['description'],
                    'isPartOf' => ['@id' => $websiteId],
                    'about' => ['@id' => $orgId],
                ],
                [
                    '@type' => 'Service',
                    '@id' => self::BASE_URL . '/#recruitment-services',
                    'name' => 'Manpower & Domestic Worker Recruitment in Brunei',
                    'provider' => ['@id' => $orgId],
                    'areaServed' => [
                        '@type' => 'Country',
                        'name' => 'Brunei Darussalam',
                    ],
                    'serviceType' => [
                        'Domestic Helper Placement',
                        'Elderly Care Assistant Placement',
                        'Skilled & General Worker Recruitment',
                        'Work Permit & Visa Documentation',
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    '@id' => $meta['canonical'] . '#breadcrumb',
                    'itemListElement' => $breadcrumbItems,
                ],
            ],
        ];
    }
}
