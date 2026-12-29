<?php

namespace App\Http\Middleware;

use App\Models\Lowongan;
use App\Support\SiteMetadata;
use Closure;
use Illuminate\Http\Request;

class ServeMarkdownForAgents
{
    public function handle(Request $request, Closure $next)
    {
        if (
            (!$request->isMethod('GET') && !$request->isMethod('HEAD')) ||
            $request->is('admin*') ||
            $request->is('portal*') ||
            $request->is('biodata*')
        ) {
            return $next($request);
        }

        if ($this->wantsMarkdown($request)) {
            $markdown = $this->renderMarkdown($request);

            return response($markdown, 200, [
                'Content-Type' => 'text/markdown; charset=utf-8',
                'Vary' => 'Accept',
            ]);
        }

        $response = $next($request);
        $response->headers->set('Vary', 'Accept', false);

        return $response;
    }

    protected function wantsMarkdown(Request $request): bool
    {
        $accept = strtolower((string) $request->header('Accept', ''));
        if (!str_contains($accept, 'text/markdown')) {
            return false;
        }

        $markdownQ = $this->mediaTypeQuality($accept, 'text/markdown');
        $htmlQ = $this->mediaTypeQuality($accept, 'text/html');

        return $markdownQ >= $htmlQ;
    }

    protected function mediaTypeQuality(string $accept, string $target): float
    {
        foreach (explode(',', $accept) as $part) {
            $segments = array_map('trim', explode(';', trim($part)));
            $type = $segments[0] ?? '';
            if ($type !== $target) {
                continue;
            }
            $q = 1.0;
            foreach (array_slice($segments, 1) as $param) {
                if (str_starts_with($param, 'q=')) {
                    $q = (float) substr($param, 2);
                }
            }
            return $q;
        }

        return 0.0;
    }

    protected function renderMarkdown(Request $request): string
    {
        $meta = SiteMetadata::forRequest($request);
        $base = SiteMetadata::BASE_URL;
        $path = $meta['path'];

        $header = "# {$meta['h1']}\n\n"
            . "{$meta['description']}\n\n";

        $body = match ($path) {
            '/' => $this->homeMarkdown($base),
            '/tentang-kami' => $this->aboutMarkdown($base),
            '/layanan' => $this->servicesMarkdown($base),
            '/lowongan' => $this->jobsMarkdown($base),
            '/panduan' => $this->guideMarkdown($base),
            '/enquiry' => $this->enquiryMarkdown($base),
            '/terms' => $this->termsMarkdown($base),
            '/privacy' => $this->privacyMarkdown($base),
            default => !empty($meta['service_slug'])
                ? $this->serviceDetailMarkdown($meta['service_slug'], $base)
                : "Canonical URL: {$meta['canonical']}\n",
        };

        $footer = "\n## Contact & Links\n\n"
            . "- Phone / WhatsApp: [" . SiteMetadata::PHONE . "](tel:" . SiteMetadata::PHONE . ")\n"
            . "- Email: [" . SiteMetadata::EMAIL . "](mailto:" . SiteMetadata::EMAIL . ")\n"
            . "- Address: Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam\n"
            . "- License No.: " . SiteMetadata::LICENSE_NO . "\n"
            . "- [About Us]({$base}/tentang-kami) | [Services]({$base}/layanan) | [Available Jobs]({$base}/lowongan) | [Contact & Enquiry]({$base}/enquiry) | [Terms of Service]({$base}/terms) | [Privacy Policy]({$base}/privacy)\n";

        return $header . $body . $footer;
    }

    protected function homeMarkdown(string $base): string
    {
        return "## About Arafaire Employment Agency\n\n"
            . "Arafaire Employment Agency is a Brunei-based recruitment agency established in 2023 and officially licensed under License No. " . SiteMetadata::LICENSE_NO . ".\n\n"
            . "We serve households, families, and businesses with trained, verified, and dependable personnel—including Domestic Helpers, Elderly Care Assistants, Waiters, Drivers, and Skilled Workers.\n\n"
            . "## Recruitment & Support Services\n\n"
            . "- **Domestic Helper**: Trained household helpers skilled in cleaning, laundry, cooking, and daily home care.\n"
            . "- **Elderly Care Assistants**: Patient, attentive caregivers experienced in supporting elderly family members.\n"
            . "- **Skilled & General Workers**: Reliable drivers, waiters, hospitality staff, and general workers for businesses.\n"
            . "- **Documentation & Visa**: Complete handling of work permits, medical clearances, and legal documentation.\n"
            . "- **Interview, Arrival & Aftercare Support**: Video/in-person interviews, airport pickup, 1–2 days pre-placement briefing, and ongoing mediation.\n\n"
            . "## 6-Step Placement Process\n\n"
            . "1. Understands Your Needs\n"
            . "2. Find Suitable Candidates\n"
            . "3. Interview & Selection\n"
            . "4. Documentation & Visa\n"
            . "5. Arrival Arrangement\n"
            . "6. Aftercare Support\n\n"
            . "Submit an enquiry at [{$base}/enquiry]({$base}/enquiry) or browse [Available Jobs]({$base}/lowongan).\n";
    }

    protected function aboutMarkdown(string $base): string
    {
        return "## Trusted Recruitment Agency in Brunei\n\n"
            . "Arafaire Employment Agency (License No. " . SiteMetadata::LICENSE_NO . ") specializes in recruiting, training, and placing skilled domestic and commercial workers for households and businesses in Brunei Darussalam.\n\n"
            . "Through our private Client Portal, verified employers can review complete candidate biodata, download CVs, shortlist up to 4 preferred candidates, and coordinate directly with our Admin team via WhatsApp.\n\n"
            . "Learn how to get started in our [Guide]({$base}/panduan) or [Submit an Enquiry]({$base}/enquiry).\n";
    }

    protected function serviceDetailMarkdown(string $slug, string $base): string
    {
        $svc = SiteMetadata::serviceCategories()[$slug] ?? null;
        if (!$svc) {
            return '';
        }

        $out = "## Overview\n\n{$svc['summary']}\n\n## Key Duties & Scope\n\n";
        foreach ($svc['duties'] as $duty) {
            $out .= "- {$duty}\n";
        }
        $out .= "\n## Screening & Verification Standards\n\n";
        foreach ($svc['requirements'] as $req) {
            $out .= "- {$req}\n";
        }
        if (!empty($svc['faqs'])) {
            $out .= "\n## Frequently Asked Questions\n\n";
            foreach ($svc['faqs'] as $faq) {
                $out .= "### {$faq['q']}\n{$faq['a']}\n\n";
            }
        }
        $out .= "Browse [Available Jobs]({$base}/lowongan), read our [Guide]({$base}/panduan), or [Request a Recruitment Consultation]({$base}/enquiry).\n";

        return $out;
    }

    protected function servicesMarkdown(string $base): string
    {
        return "## Comprehensive Manpower Solutions\n\n"
            . "- **Domestic Helper**: Cleaning, laundry, cooking, and daily home care.\n"
            . "- **Baby Sitter & Caregiver**: Childcare and elderly family member support.\n"
            . "- **Waiters & Hospitality**: Restaurant, hospitality, and customer service staff.\n"
            . "- **Driver**: Experienced private household and corporate drivers.\n\n"
            . "Request a candidate at [{$base}/enquiry]({$base}/enquiry).\n";
    }

    protected function jobsMarkdown(string $base): string
    {
        $lines = ["## Open Job Categories\n"];
        try {
            $jobs = Lowongan::where('status', 'buka')->latest()->get();
            if ($jobs->isEmpty()) {
                $lines[] = "No open job categories listed right now. Please contact us via {$base}/enquiry.";
            } else {
                foreach ($jobs as $job) {
                    $loc = $job->lokasi ?: 'Brunei Darussalam';
                    $desc = trim((string) $job->deskripsi);
                    $lines[] = "- **{$job->posisi}** ({$loc})" . ($desc !== '' ? ": {$desc}" : '');
                }
            }
        } catch (\Throwable $e) {
            $lines[] = "- Domestic Helper, Elderly Care Assistant, Baby Sitter, Driver, Waiters & Hospitality Staff.";
        }

        return implode("\n", $lines) . "\n";
    }

    protected function guideMarkdown(string $base): string
    {
        return "## 4 Easy Steps to Shortlist Candidates\n\n"
            . "1. **Send Enquiry / Chat WA**: Submit your name, WhatsApp number, and job requirement at [{$base}/enquiry]({$base}/enquiry).\n"
            . "2. **Receive Portal Account**: Our Brunei Admin confirms your request and sends your private portal username and password via WhatsApp.\n"
            . "3. **Login & Select Candidates**: Review full biodata, download CV PDFs, and shortlist up to 4 candidates (valid 3 days from first login).\n"
            . "4. **Confirm via WhatsApp**: Send your shortlisted candidates directly to our Brunei Admin.\n";
    }

    protected function enquiryMarkdown(string $base): string
    {
        return "## Send Enquiry to Admin\n\n"
            . "Submit an enquiry via `POST {$base}/enquiry` with JSON fields:\n\n"
            . "- `name` (required, string)\n"
            . "- `phone` (required, string, WhatsApp or phone number)\n"
            . "- `need_type` (required, string: Domestic Helper, Elderly Care Assistant, Skilled & General Worker, Other)\n"
            . "- `note` (optional, string)\n";
    }

    protected function termsMarkdown(string $base): string
    {
        return "## Key Terms\n\n"
            . "- **Licensed Operation**: Arafaire Employment Agency operates in Brunei Darussalam under License No. " . SiteMetadata::LICENSE_NO . ".\n"
            . "- **Client Portal Access**: Portal credentials are issued to verified employers for candidate evaluation and remain active temporarily to protect candidate privacy.\n"
            . "- **Shortlisting & Placement**: Shortlisting up to 4 candidates does not constitute an employment contract until formal documentation, medical clearance, and work permit approvals are completed.\n"
            . "- **Enquiries**: Contact us at " . SiteMetadata::EMAIL . " or " . SiteMetadata::PHONE . " for questions.\n";
    }

    protected function privacyMarkdown(string $base): string
    {
        return "## Data Collection & Protection\n\n"
            . "- **Client Enquiry Data**: Name, phone/WhatsApp number, and staffing requirements are used solely to coordinate recruitment consultations and issue Client Portal access.\n"
            . "- **Candidate Privacy**: Candidate biodata and documents are restricted to authenticated Client Portal sessions and are not publicly indexed.\n"
            . "- **Contact**: For privacy inquiries, email " . SiteMetadata::EMAIL . " or call " . SiteMetadata::PHONE . ".\n";
    }
}
