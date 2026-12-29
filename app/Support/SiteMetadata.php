<?php

namespace App\Support;

use App\Models\Lowongan;
use Illuminate\Http\Request;

class SiteMetadata
{
    public const BASE_URL = 'https://arafaire.com';
    public const ORG_NAME = 'Arafaire Employment Agency';
    public const LICENSE_NO = 'PJB/LPA/2026/159';
    public const PHONE = '+6738927926';
    public const EMAIL = 'info@arafaire.com';
    public const ADDRESS = 'Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam';
    public const HOURS = 'Monday – Saturday, 08:30 – 17:30 (BNT)';

    /**
     * Dedicated service category definitions (used by Vue, Blade fallback, Markdown, Sitemap, and JSON-LD).
     */
    public static function serviceCategories(): array
    {
        return [
            'domestic-helpers' => [
                'slug' => 'domestic-helpers',
                'path' => '/layanan/domestic-helpers',
                'name' => 'Domestic Helpers in Brunei',
                'title' => 'Domestic Helpers in Brunei | Arafaire Employment Agency',
                'description' => 'Hire verified, trained domestic helpers (ART) in Brunei Darussalam through Arafaire Employment Agency (License No. ' . self::LICENSE_NO . '). Full screening, visa processing, and aftercare.',
                'h1' => 'Domestic Helpers in Brunei Darussalam',
                'subtitle' => 'Reliable, screened household helpers for families across Brunei-Muara, Tutong, Belait, and Temburong.',
                'summary' => 'Arafaire Employment Agency recruits, screens, and places trained domestic helpers skilled in daily housekeeping, laundry, ironing, meal preparation, and family home care in Brunei Darussalam.',
                'duties' => [
                    'Daily house cleaning, sweeping, mopping, and home organization',
                    'Laundry, ironing, and wardrobe care',
                    'Halal home cooking and kitchen hygiene (Malay, Indonesian, and basic international dishes)',
                    'Assisting families with daily household routines and childcare support',
                ],
                'requirements' => [
                    'Background identity verification and valid passport',
                    'Pre-departure and arrival medical fitness clearance',
                    'Skill and language assessment (Malay/Indonesian & basic English)',
                    '1–2 days pre-placement orientation on Brunei culture and house rules',
                ],
                'faqs' => [
                    [
                        'q' => 'How do I hire a domestic helper in Brunei through Arafaire?',
                        'a' => 'Submit a recruitment enquiry via our website or WhatsApp, receive private Client Portal access to review verified biodata, interview shortlisted candidates, and our team handles work permits, visas, arrival, and aftercare.',
                    ],
                    [
                        'q' => 'Are Arafaire domestic helpers medically cleared and verified?',
                        'a' => 'Yes. Every candidate undergoes identity verification, skill screening, and mandatory medical check-ups before placement under Brunei Darussalam regulations.',
                    ],
                    [
                        'q' => 'Is Arafaire Employment Agency officially licensed in Brunei?',
                        'a' => 'Yes. Arafaire Employment Agency is officially licensed in Brunei Darussalam under License No. ' . self::LICENSE_NO . ' and operates from Kiarong, Brunei-Muara.',
                    ],
                ],
            ],
            'caregivers' => [
                'slug' => 'caregivers',
                'path' => '/layanan/caregivers',
                'name' => 'Caregivers & Elderly Care Assistants in Brunei',
                'title' => 'Caregivers & Elderly Care Assistants in Brunei | Arafaire Employment Agency',
                'description' => 'Hire compassionate elderly care assistants and baby sitters in Brunei Darussalam from Arafaire Employment Agency (License No. ' . self::LICENSE_NO . '). Screened caregivers with full placement support.',
                'h1' => 'Caregivers & Elderly Care Assistants in Brunei',
                'subtitle' => 'Patient, attentive caregivers for elderly family members and young children across Brunei Darussalam.',
                'summary' => 'We connect Brunei families with verified elderly care assistants and baby sitters experienced in daily mobility support, companionship, medication reminders, and safe childcare routines.',
                'duties' => [
                    'Attentive daily assistance and companionship for elderly family members',
                    'Support with mobility, personal hygiene, meal preparation, and daily routines',
                    'Childcare and baby-sitting support for infants and school-age children',
                    'Maintaining a clean, safe, and calm home environment',
                ],
                'requirements' => [
                    'Screened caregiving or childcare experience and temperament assessment',
                    'Medical clearance and verified personal documentation',
                    'Video or in-person interview with the employer before selection',
                    'Pre-placement briefing on family care expectations and safety',
                ],
                'faqs' => [
                    [
                        'q' => 'Can I interview the caregiver before confirming placement?',
                        'a' => 'Yes. Through our Client Portal you can review full candidate biodata, shortlist up to 4 candidates, and schedule video or in-person interviews.',
                    ],
                    [
                        'q' => 'Do you provide both elderly care assistants and baby sitters in Brunei?',
                        'a' => 'Yes. We recruit caregivers experienced in elderly support as well as baby sitters for households across Brunei-Muara, Tutong, Kuala Belait, and Temburong.',
                    ],
                    [
                        'q' => 'What aftercare support is included after arrival?',
                        'a' => 'Our Brunei Admin team provides 1–2 days pre-placement orientation and ongoing check-ins and mediation support after the caregiver begins work.',
                    ],
                ],
            ],
            'drivers' => [
                'slug' => 'drivers',
                'path' => '/layanan/drivers',
                'name' => 'Private & Corporate Drivers in Brunei',
                'title' => 'Private & Corporate Drivers in Brunei | Arafaire Employment Agency',
                'description' => 'Recruit experienced private household and corporate drivers in Brunei Darussalam via Arafaire Employment Agency (License No. ' . self::LICENSE_NO . '). Verified licenses and full visa handling.',
                'h1' => 'Private & Corporate Drivers in Brunei',
                'subtitle' => 'Dependable, licensed drivers for private households, families, and commercial operations in Brunei Darussalam.',
                'summary' => 'Arafaire Employment Agency sources experienced drivers with verified driving licenses, clean safety records, and strong familiarity with vehicle upkeep for Brunei households and companies.',
                'duties' => [
                    'Safe daily commuting for family members, school runs, and executives',
                    'Commercial delivery, logistics, and corporate transport support',
                    'Routine vehicle cleanliness, basic inspection, and maintenance scheduling',
                    'Punctual route planning across Bandar Seri Begawan, Gadong, Kiarong, and Brunei districts',
                ],
                'requirements' => [
                    'Verified valid driving license (SIM A / B1 / B2 / International license)',
                    'Background check, work history review, and medical clearance',
                    'Direct employer interview prior to work permit processing',
                    'Full work permit, visa, and arrival coordination by Arafaire',
                ],
                'faqs' => [
                    [
                        'q' => 'Are driver candidates verified for valid driving licenses?',
                        'a' => 'Yes. We verify each candidate’s driving license documentation and driving history before presenting profiles in our Client Portal.',
                    ],
                    [
                        'q' => 'Do you supply drivers for both households and companies in Brunei?',
                        'a' => 'Yes. We place private family drivers as well as commercial and corporate drivers for businesses in Brunei Darussalam.',
                    ],
                    [
                        'q' => 'Who handles work permits and arrival documentation?',
                        'a' => 'Arafaire Employment Agency manages the end-to-end documentation, medical clearance, work permit, visa, and airport arrival arrangements.',
                    ],
                ],
            ],
            'hospitality-staff' => [
                'slug' => 'hospitality-staff',
                'path' => '/layanan/hospitality-staff',
                'name' => 'Waiters & Hospitality Staff in Brunei',
                'title' => 'Waiters & Hospitality Staff in Brunei | Arafaire Employment Agency',
                'description' => 'Recruit skilled waiters, baristas, kitchen assistants, and hospitality staff in Brunei Darussalam with Arafaire Employment Agency (License No. ' . self::LICENSE_NO . ').',
                'h1' => 'Waiters & Hospitality Staff in Brunei',
                'subtitle' => 'Reliable front-of-house, F&B, and service personnel for restaurants, cafes, and businesses in Brunei.',
                'summary' => 'We assist restaurants, cafes, retail outlets, and hospitality businesses in Brunei Darussalam to recruit verified waiters, cashiers, baristas, kitchen helpers, and general service staff.',
                'duties' => [
                    'Attentive table service, order taking, and guest hospitality',
                    'Cafe, barista, cashier, and counter operations support',
                    'Food preparation assistance and strict kitchen cleanliness',
                    'Team coordination for busy F&B and hospitality shifts',
                ],
                'requirements' => [
                    'Relevant F&B, hospitality, or customer service experience',
                    'Communication skills in Malay/Indonesian and English',
                    'Verified identity documents and medical fitness check',
                    'Compliant Brunei work permit and visa processing',
                ],
                'faqs' => [
                    [
                        'q' => 'What hospitality roles can Arafaire recruit for Brunei businesses?',
                        'a' => 'We recruit waiters, cafe baristas, kitchen assistants, cashiers, and general hospitality workers tailored to your business requirements.',
                    ],
                    [
                        'q' => 'Can businesses shortlist multiple candidates at once?',
                        'a' => 'Yes. Verified employers receive private Client Portal access to compare candidate biodata, download CVs, and shortlist preferred candidates for interviews.',
                    ],
                    [
                        'q' => 'How do we start a hospitality staffing request?',
                        'a' => 'Submit your staffing needs on our Enquiry page or message our Brunei Admin via WhatsApp (+673 892 7926) for a consultation.',
                    ],
                ],
            ],
        ];
    }

    /**
     * Return per-route metadata (title, description, h1, canonical, breadcrumbs).
     */
    public static function forRequest(Request $request): array
    {
        $path = '/' . ltrim($request->path(), '/');
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $pages = self::pages();
        $meta = $pages[$path] ?? [
            'title' => self::ORG_NAME . ' — Brunei Recruitment Agency',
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
        $pages = [
            '/' => [
                'title' => 'Brunei Recruitment Agency | Domestic Helpers, Caregivers & Skilled Workers',
                'description' => 'Arafaire Employment Agency is a licensed Brunei recruitment agency (License No. ' . self::LICENSE_NO . ') providing verified domestic helpers, elderly care assistants, drivers, waiters, and skilled workers.',
                'h1' => 'Brunei Recruitment Agency — Connecting Talent',
                'priority' => '1.0',
                'changefreq' => 'weekly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                ],
            ],
            '/tentang-kami' => [
                'title' => 'About Us | Arafaire Employment Agency Brunei',
                'description' => 'Learn about Arafaire Employment Agency, a licensed Brunei recruitment agency (License No. ' . self::LICENSE_NO . ') in Kiarong, Brunei Darussalam established in 2023.',
                'h1' => 'About Arafaire Employment Agency',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'About Us', 'url' => self::BASE_URL . '/tentang-kami'],
                ],
            ],
            '/layanan' => [
                'title' => 'Recruitment Services in Brunei | Domestic Helpers, Caregivers, Drivers & Hospitality',
                'description' => 'Explore licensed manpower and recruitment services in Brunei Darussalam: Domestic Helpers, Caregivers, Drivers, and Hospitality Staff by Arafaire Employment Agency.',
                'h1' => 'Recruitment Services in Brunei Darussalam',
                'priority' => '0.9',
                'changefreq' => 'weekly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Services', 'url' => self::BASE_URL . '/layanan'],
                ],
            ],
            '/lowongan' => [
                'title' => 'Available Jobs in Brunei — Domestic Helpers, Caregivers, Drivers & Hospitality | Arafaire',
                'description' => 'Browse open job categories and available manpower positions in Brunei Darussalam managed by Arafaire Employment Agency (License No. ' . self::LICENSE_NO . ').',
                'h1' => 'Available Jobs & Manpower Categories in Brunei',
                'priority' => '0.9',
                'changefreq' => 'daily',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Available Jobs', 'url' => self::BASE_URL . '/lowongan'],
                ],
            ],
            '/panduan' => [
                'title' => 'Guide to Hiring & Selecting Candidates in Brunei | Arafaire Employment Agency',
                'description' => '4 easy steps to request Client Portal access, review candidate biodata, shortlist workers, and confirm recruitment via WhatsApp in Brunei.',
                'h1' => 'Guide to Selecting Candidates',
                'priority' => '0.7',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Guide', 'url' => self::BASE_URL . '/panduan'],
                ],
            ],
            '/enquiry' => [
                'title' => 'Contact & Recruitment Enquiry in Brunei | Arafaire Employment Agency',
                'description' => 'Request a recruitment consultation or Client Portal access with Arafaire Employment Agency in Kiarong, Brunei Darussalam via WhatsApp, phone, or email.',
                'h1' => 'Request a Recruitment Consultation in Brunei',
                'priority' => '0.8',
                'changefreq' => 'monthly',
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Contact & Enquiry', 'url' => self::BASE_URL . '/enquiry'],
                ],
            ],
            '/terms' => [
                'title' => 'Terms of Service | Arafaire Employment Agency',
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
                'title' => 'Privacy Policy | Arafaire Employment Agency',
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

        foreach (self::serviceCategories() as $svc) {
            $pages[$svc['path']] = [
                'title' => $svc['title'],
                'description' => $svc['description'],
                'h1' => $svc['h1'],
                'priority' => '0.85',
                'changefreq' => 'weekly',
                'service_slug' => $svc['slug'],
                'breadcrumbs' => [
                    ['name' => 'Home', 'url' => self::BASE_URL . '/'],
                    ['name' => 'Services', 'url' => self::BASE_URL . '/layanan'],
                    ['name' => $svc['name'], 'url' => self::BASE_URL . $svc['path']],
                ],
            ];
        }

        return $pages;
    }

    /**
     * Build the JSON-LD @graph structured data for a given request.
     * Ensures every BreadcrumbList item has an explicit non-empty name & item URL,
     * and adds Service + FAQPage nodes where visible on the page.
     */
    public static function jsonLd(Request $request): array
    {
        $meta = self::forRequest($request);
        $orgId = self::BASE_URL . '/#organization';
        $websiteId = self::BASE_URL . '/#website';

        $graph = [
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
                'openingHours' => 'Mo-Sa 08:30-17:30',
                'areaServed' => [
                    '@type' => 'Country',
                    'name' => 'Brunei Darussalam',
                ],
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
        ];

        // Emit valid BreadcrumbList with explicit non-empty name on every ListItem
        $breadcrumbItems = [];
        foreach ($meta['breadcrumbs'] as $index => $crumb) {
            if (empty($crumb['name']) || empty($crumb['url'])) {
                continue;
            }
            $breadcrumbItems[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => [
                    '@id' => $crumb['url'],
                    'name' => $crumb['name'],
                ],
            ];
        }
        if (count($breadcrumbItems) > 0) {
            $graph[] = [
                '@type' => 'BreadcrumbList',
                '@id' => $meta['canonical'] . '#breadcrumb',
                'name' => 'Breadcrumb',
                'itemListElement' => $breadcrumbItems,
            ];
        }

        // Add dedicated Service & FAQPage schema for individual service category pages
        if (!empty($meta['service_slug'])) {
            $svc = self::serviceCategories()[$meta['service_slug']] ?? null;
            if ($svc) {
                $graph[] = [
                    '@type' => 'Service',
                    '@id' => $meta['canonical'] . '#service',
                    'name' => $svc['name'],
                    'description' => $svc['description'],
                    'provider' => ['@id' => $orgId],
                    'areaServed' => [
                        '@type' => 'Country',
                        'name' => 'Brunei Darussalam',
                    ],
                ];

                if (!empty($svc['faqs'])) {
                    $faqEntities = [];
                    foreach ($svc['faqs'] as $faq) {
                        $faqEntities[] = [
                            '@type' => 'Question',
                            'name' => $faq['q'],
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $faq['a'],
                            ],
                        ];
                    }
                    $graph[] = [
                        '@type' => 'FAQPage',
                        '@id' => $meta['canonical'] . '#faq',
                        'mainEntity' => $faqEntities,
                    ];
                }
            }
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    /**
     * Build crawlable server-rendered fallback HTML content for public pages
     * so search engines and non-JS agents see complete, unique content per route.
     */
    public static function fallbackSections(Request $request): array
    {
        $meta = self::forRequest($request);
        $path = $meta['path'];

        if (!empty($meta['service_slug'])) {
            $svc = self::serviceCategories()[$meta['service_slug']] ?? null;
            if ($svc) {
                return [
                    'intro' => $svc['summary'],
                    'sections' => [
                        ['heading' => 'Key Duties & Scope', 'items' => $svc['duties']],
                        ['heading' => 'Screening & Verification Standards', 'items' => $svc['requirements']],
                    ],
                    'faqs' => $svc['faqs'],
                ];
            }
        }

        if ($path === '/layanan') {
            $items = [];
            foreach (self::serviceCategories() as $svc) {
                $items[] = [
                    'label' => $svc['name'],
                    'href' => $svc['path'],
                    'desc' => $svc['summary'],
                ];
            }
            return [
                'intro' => 'Arafaire Employment Agency (License No. ' . self::LICENSE_NO . ') provides licensed recruitment solutions for households, families, and businesses across Brunei Darussalam — from candidate screening and interviews to work permit documentation, arrival arrangements, and ongoing aftercare.',
                'links' => $items,
                'sections' => [
                    [
                        'heading' => 'End-to-End Recruitment Support',
                        'items' => [
                            'Video and in-person candidate interviews',
                            'Work permit, visa, and medical clearance handling',
                            'Airport arrival coordination and 1–2 days pre-placement orientation',
                            'Responsive aftercare and mediation support in Brunei Darussalam',
                        ],
                    ],
                ],
            ];
        }

        if ($path === '/lowongan') {
            $jobItems = [];
            try {
                $jobs = Lowongan::where('status', 'buka')->latest()->get();
                foreach ($jobs as $job) {
                    $updated = $job->updated_at ? $job->updated_at->format('d M Y') : '';
                    $loc = $job->lokasi ?: 'Brunei Darussalam';
                    $skills = trim((string) $job->skill);
                    $jobItems[] = "{$job->posisi} ({$loc} — Open" . ($updated ? ", updated {$updated}" : '') . ")" . ($skills !== '' && $skills !== '-' ? " | Skills: {$skills}" : '');
                }
            } catch (\Throwable $e) {
                $jobItems = [
                    'Domestic Helper (Brunei Darussalam — Open)',
                    'Elderly Care Assistant & Baby Sitter (Brunei Darussalam — Open)',
                    'Private & Corporate Driver (Brunei Darussalam — Open)',
                    'Waiters & Hospitality Staff (Brunei Darussalam — Open)',
                ];
            }

            return [
                'intro' => 'Browse active job categories and manpower positions currently open through Arafaire Employment Agency in Brunei Darussalam. Submit an enquiry to request private Client Portal access and review verified candidate biodata.',
                'sections' => [
                    ['heading' => 'Currently Available Positions in Brunei', 'items' => $jobItems],
                ],
            ];
        }

        if ($path === '/enquiry') {
            return [
                'intro' => 'Request a recruitment consultation or private Client Portal access with Arafaire Employment Agency in Kiarong, Brunei Darussalam. Submit your staffing requirements (Domestic Helper, Elderly Care Assistant, Driver, Waiter, or Skilled Worker) and our Brunei Admin team will respond directly via WhatsApp.',
                'sections' => [
                    [
                        'heading' => 'How to Reach Arafaire Employment Agency',
                        'items' => [
                            'Official License No.: ' . self::LICENSE_NO,
                            'Office Address: ' . self::ADDRESS,
                            'Operating Hours: ' . self::HOURS,
                            'Service Area: Brunei-Muara, Tutong, Kuala Belait, Seria, and Temburong',
                            'WhatsApp / Telephone: ' . self::PHONE . ' | Email: ' . self::EMAIL,
                        ],
                    ],
                ],
            ];
        }

        if ($path === '/') {
            $serviceLinks = [];
            foreach (self::serviceCategories() as $svc) {
                $serviceLinks[] = [
                    'label' => $svc['name'],
                    'href' => $svc['path'],
                    'desc' => $svc['subtitle'],
                ];
            }
            return [
                'intro' => 'Arafaire Employment Agency is an officially licensed Brunei recruitment agency (License No. ' . self::LICENSE_NO . ') established in 2023 in Kiarong, Brunei Darussalam. We connect households and businesses with screened Domestic Helpers, Elderly Care Assistants, Drivers, Waiters, and Skilled Workers.',
                'links' => $serviceLinks,
                'sections' => [
                    [
                        'heading' => 'Why Employers in Brunei Choose Arafaire',
                        'items' => [
                            'Officially licensed under License No. ' . self::LICENSE_NO . ' in Brunei Darussalam',
                            'Verified candidates with background checks, skill assessment, and medical clearance',
                            'Private Client Portal to review full biodata and shortlist up to 4 candidates',
                            'End-to-end work permit, visa, airport arrival, pre-placement briefing, and aftercare',
                        ],
                    ],
                ],
            ];
        }

        return [
            'intro' => $meta['description'],
            'sections' => [],
        ];
    }
}
