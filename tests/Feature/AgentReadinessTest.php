<?php

namespace Tests\Feature;

use Tests\TestCase;

class AgentReadinessTest extends TestCase
{
    public function test_robots_txt_declares_content_signal_and_sitemap(): void
    {
        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);

        $content = file_get_contents($robotsPath);
        $this->assertStringContainsString('Content-Signal:', $content);
        $this->assertStringContainsString('Sitemap: https://arafaire.com/sitemap.xml', $content);
    }

    public function test_sitemap_xml_is_valid_and_lists_public_urls(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml);

        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }

        $this->assertContains('https://arafaire.com/', $locs);
        $this->assertContains('https://arafaire.com/tentang-kami', $locs);
        $this->assertContains('https://arafaire.com/layanan', $locs);
        $this->assertContains('https://arafaire.com/lowongan', $locs);
        $this->assertContains('https://arafaire.com/panduan', $locs);
        $this->assertContains('https://arafaire.com/enquiry', $locs);
        $this->assertContains('https://arafaire.com/terms', $locs);
        $this->assertContains('https://arafaire.com/privacy', $locs);
        $this->assertContains('https://arafaire.com/layanan/domestic-helpers', $locs);
        $this->assertContains('https://arafaire.com/layanan/caregivers', $locs);
        $this->assertContains('https://arafaire.com/layanan/drivers', $locs);
        $this->assertContains('https://arafaire.com/layanan/hospitality-staff', $locs);
    }

    public function test_llms_txt_is_served(): void
    {
        $response = $this->get('/llms.txt');

        $response->assertStatus(200);
        $this->assertStringContainsString('text/plain', $response->headers->get('Content-Type'));
        $response->assertSee('Arafaire Employment Agency');
        $response->assertSee('https://arafaire.com/lowongan');
        $response->assertSee('https://arafaire.com/enquiry');
    }

    public function test_mcp_server_card_is_published(): void
    {
        $response = $this->get('/.well-known/mcp/server-card.json');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'name',
            'version',
            'endpoint',
            'serverInfo' => ['name', 'version'],
            'capabilities' => ['tools', 'resources'],
            'tools',
        ]);
    }

    public function test_homepage_serves_markdown_when_requested(): void
    {
        $response = $this->get('/', ['Accept' => 'text/markdown']);

        $response->assertStatus(200);
        $this->assertStringContainsString('text/markdown', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Accept', $response->headers->get('Vary'));
        $response->assertSee('# Brunei Recruitment Agency — Connecting Talent');
        $response->assertSee('mailto:info@arafaire.com');
        $response->assertSee('tel:+6738927926');
    }

    public function test_homepage_html_has_meta_heading_json_ld_links_and_contact(): void
    {
        $response = $this->get('/', ['Accept' => 'text/html']);

        $response->assertStatus(200);
        $html = $response->getContent();

        $this->assertStringContainsString('<title inertia>', $html);
        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://arafaire.com/"', $html);

        $this->assertSame(1, substr_count($html, '<h1>'));
        $this->assertStringContainsString('href="/tentang-kami"', $html);
        $this->assertStringContainsString('href="/enquiry"', $html);
        $this->assertStringContainsString('href="/terms"', $html);
        $this->assertStringContainsString('href="mailto:info@arafaire.com"', $html);
        $this->assertStringContainsString('href="tel:+6738927926"', $html);

        $this->assertMatchesRegularExpression('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html);
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $jsonLd = json_decode($matches[1], true);
        $this->assertIsArray($jsonLd);
        $this->assertArrayHasKey('@graph', $jsonLd);

        $types = [];
        $hasSameAs = false;
        foreach ($jsonLd['@graph'] as $node) {
            foreach ((array) ($node['@type'] ?? []) as $t) {
                $types[] = $t;
            }
            if (!empty($node['sameAs'])) {
                $hasSameAs = true;
            }
        }

        $this->assertContains('Organization', $types);
        $this->assertContains('LocalBusiness', $types);
        $this->assertContains('WebSite', $types);
        $this->assertContains('WebPage', $types);
        $this->assertContains('Service', $types);
        $this->assertContains('BreadcrumbList', $types);
        $this->assertTrue($hasSameAs);
    }

    public function test_public_pages_return_200_with_unique_metadata(): void
    {
        $paths = [
            '/tentang-kami',
            '/layanan',
            '/layanan/domestic-helpers',
            '/layanan/caregivers',
            '/layanan/drivers',
            '/layanan/hospitality-staff',
            '/lowongan',
            '/panduan',
            '/enquiry',
            '/terms',
            '/privacy',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path, ['Accept' => 'text/html']);
            $response->assertStatus(200);
            $html = $response->getContent();
            $this->assertStringContainsString('<link rel="canonical" href="https://arafaire.com' . $path . '"', $html);
            $this->assertSame(1, substr_count($html, '<h1>'));
        }
    }

    public function test_service_detail_page_has_valid_breadcrumb_and_faq_json_ld(): void
    {
        $response = $this->get('/layanan/domestic-helpers', ['Accept' => 'text/html']);
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);
        $jsonLd = json_decode($matches[1], true);
        $this->assertIsArray($jsonLd);

        $hasFaq = false;
        $hasNamedBreadcrumb = false;
        foreach ($jsonLd['@graph'] as $node) {
            if (($node['@type'] ?? null) === 'FAQPage' && !empty($node['mainEntity'])) {
                $hasFaq = true;
            }
            if (($node['@type'] ?? null) === 'BreadcrumbList') {
                $allNamed = true;
                foreach ($node['itemListElement'] as $item) {
                    if (empty($item['name']) || empty($item['item']['name'])) {
                        $allNamed = false;
                    }
                }
                $hasNamedBreadcrumb = $allNamed && count($node['itemListElement']) === 3;
            }
        }

        $this->assertTrue($hasFaq);
        $this->assertTrue($hasNamedBreadcrumb);
    }
}
