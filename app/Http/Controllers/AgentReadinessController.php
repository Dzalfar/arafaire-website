<?php

namespace App\Http\Controllers;

use App\Support\SiteMetadata;
use Illuminate\Http\Response;

class AgentReadinessController extends Controller
{
    public function sitemap(): Response
    {
        $lastmod = now()->toDateString();
        $urls = [];

        foreach (SiteMetadata::pages() as $path => $page) {
            $loc = SiteMetadata::BASE_URL . ($path === '/' ? '/' : $path);
            $urls[] = sprintf(
                "  <url>\n    <loc>%s</loc>\n    <lastmod>%s</lastmod>\n    <changefreq>%s</changefreq>\n    <priority>%s</priority>\n  </url>",
                e($loc),
                $lastmod,
                $page['changefreq'],
                $page['priority']
            );
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            . implode("\n", $urls) . "\n"
            . "</urlset>\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }

    public function llmsTxt(): Response
    {
        $base = SiteMetadata::BASE_URL;
        $content = <<<TXT
# Arafaire Employment Agency

> Licensed recruitment agency in Brunei Darussalam (License No. PJB/LPA/2026/159), established in 2023. We connect households, families, and businesses with verified domestic helpers, elderly care assistants, drivers, waiters, and skilled workers—handling screening, interviews, work permits, arrival arrangements, and aftercare.

## Key Pages

- [Home]({$base}/): Overview of Arafaire Employment Agency, recruitment services, 6-step placement process, and enquiry form.
- [About Us]({$base}/tentang-kami): Agency background, license details (PJB/LPA/2026/159), and client portal overview.
- [Our Services]({$base}/layanan): Overview of manpower recruitment services in Brunei.
- [Domestic Helpers in Brunei]({$base}/layanan/domestic-helpers): Verified domestic helpers (ART) for Brunei households.
- [Caregivers & Elderly Care in Brunei]({$base}/layanan/caregivers): Screened elderly care assistants and baby sitters.
- [Private & Corporate Drivers in Brunei]({$base}/layanan/drivers): Licensed household and commercial drivers.
- [Waiters & Hospitality Staff in Brunei]({$base}/layanan/hospitality-staff): Waiters, baristas, and F&B staff for Brunei businesses.
- [Available Jobs]({$base}/lowongan): Current open job categories and manpower positions in Brunei.
- [Candidate Selection Guide]({$base}/panduan): 4-step guide to requesting Client Portal access and shortlisting candidates.
- [Contact & Enquiry]({$base}/enquiry): Submit a recruitment enquiry or request Client Portal access via WhatsApp.
- [Terms of Service]({$base}/terms): Terms governing enquiries, portal usage, and recruitment services.
- [Privacy Policy]({$base}/privacy): How client and candidate information is protected.

## Contact & Location

- Address: Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam
- Phone / WhatsApp: +6738927926
- Email: info@arafaire.com
- Instagram: https://www.instagram.com/Arafaire_Employment_Agency

## Machine-Readable Endpoints

- Sitemap: {$base}/sitemap.xml
- MCP Server Card: {$base}/.well-known/mcp/server-card.json
- Markdown Content Negotiation: Send `Accept: text/markdown` on any public page URL.
TXT;

        return response($content . "\n", 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
        ]);
    }

    public function mcpServerCard(): \Illuminate\Http\JsonResponse
    {
        $base = SiteMetadata::BASE_URL;

        return response()->json([
            'name' => 'arafaire-employment-agency',
            'version' => '1.0.0',
            'endpoint' => $base . '/enquiry',
            'protocolVersion' => '2025-03-26',
            'serverInfo' => [
                'name' => 'arafaire-employment-agency',
                'version' => '1.0.0',
                'title' => SiteMetadata::ORG_NAME,
            ],
            'description' => 'Official recruitment agency in Brunei Darussalam (License No. ' . SiteMetadata::LICENSE_NO . ') connecting households and businesses with verified domestic helpers, caregivers, drivers, waiters, and skilled workers.',
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
                'resources' => [
                    'subscribe' => false,
                    'listChanged' => false,
                ],
            ],
            'tools' => [
                [
                    'name' => 'submit_client_enquiry',
                    'description' => 'Submit a recruitment enquiry to Arafaire Employment Agency Admin via WhatsApp.',
                    'inputSchema' => [
                        'type' => 'object',
                        'properties' => [
                            'name' => [
                                'type' => 'string',
                                'description' => 'Full name of the employer or client',
                            ],
                            'phone' => [
                                'type' => 'string',
                                'description' => 'WhatsApp or phone number (e.g. +6738927926)',
                            ],
                            'need_type' => [
                                'type' => 'string',
                                'description' => 'Service needed (Domestic Helper, Elderly Care Assistant, Skilled & General Worker, Other)',
                            ],
                            'note' => [
                                'type' => 'string',
                                'description' => 'Optional details about household or business requirements',
                            ],
                        ],
                        'required' => ['name', 'phone', 'need_type'],
                    ],
                ],
                [
                    'name' => 'get_agency_contact',
                    'description' => 'Get official contact details, office address, and licensing information for Arafaire Employment Agency.',
                    'inputSchema' => [
                        'type' => 'object',
                        'properties' => (object) [],
                    ],
                ],
            ],
            'resources' => [
                [
                    'uri' => $base . '/llms.txt',
                    'name' => 'Agency Overview (llms.txt)',
                    'mimeType' => 'text/plain',
                ],
                [
                    'uri' => $base . '/lowongan',
                    'name' => 'Available Job Categories',
                    'mimeType' => 'text/markdown',
                ],
            ],
            'documentation' => $base . '/llms.txt',
        ], 200, [
            'Content-Type' => 'application/json; charset=utf-8',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
