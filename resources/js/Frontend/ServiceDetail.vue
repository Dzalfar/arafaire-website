<template>
    <base-layout>
        <Head>
            <title>{{ service.title }}</title>
            <meta name="description" :content="service.description" head-key="description" />
        </Head>

        <!-- Hero -->
        <section class="py-5 px-3 text-white" style="background: linear-gradient(135deg, #0E4D45 0%, #1D7364 100%);">
            <div class="container py-2">
                <nav aria-label="Breadcrumb" class="mb-3 small">
                    <Link href="/" class="text-white-50 text-decoration-none">Home</Link>
                    <span class="mx-2 text-white-50">/</span>
                    <Link href="/layanan" class="text-white-50 text-decoration-none">Services</Link>
                    <span class="mx-2 text-white-50">/</span>
                    <span class="text-white fw-semibold">{{ service.name }}</span>
                </nav>
                <span class="badge bg-white text-dark rounded-pill px-3 py-2 mb-3 fw-bold">
                    LICENSED BRUNEI RECRUITMENT AGENCY · PJB/LPA/2026/159
                </span>
                <h1 class="display-6 fw-bold text-white mb-2">{{ service.h1 }}</h1>
                <p class="lead mb-4" style="color: #E3F2E8; max-width: 760px;">
                    {{ service.subtitle }}
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <Link href="/enquiry" class="btn btn-light fw-bold px-4 py-2 rounded-3" style="color: #0E4D45;">
                        <i class="fab fa-whatsapp me-2"></i> Request a Recruitment Consultation
                    </Link>
                    <Link href="/lowongan" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-3">
                        <i class="fa fa-briefcase me-2"></i> View Available Jobs in Brunei
                    </Link>
                </div>
            </div>
        </section>

        <!-- Overview, Duties & Verification -->
        <section class="py-5" style="background: #F4F9F7;">
            <div class="container">
                <div class="row g-4 mb-5">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 h-100">
                            <h2 class="h4 fw-bold mb-3" style="color: #0E4D45;">Service Overview</h2>
                            <p class="text-muted mb-4" style="line-height: 1.75;">
                                {{ service.summary }}
                            </p>

                            <h2 class="h5 fw-bold mb-3" style="color: #0E4D45;">Key Duties &amp; Scope</h2>
                            <ul class="text-muted mb-4" style="line-height: 1.75;">
                                <li v-for="(duty, idx) in service.duties" :key="'duty-' + idx" class="mb-2">{{ duty }}</li>
                            </ul>

                            <h2 class="h5 fw-bold mb-3" style="color: #0E4D45;">Screening, Verification &amp; Placement Standards</h2>
                            <ul class="text-muted mb-0" style="line-height: 1.75;">
                                <li v-for="(req, idx) in service.requirements" :key="'req-' + idx" class="mb-2">{{ req }}</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: #0E4D45;">
                            <h2 class="h5 fw-bold text-white mb-3">Verified Brunei Agency</h2>
                            <ul class="list-unstyled small mb-4" style="color: #E3F2E8; line-height: 1.7;">
                                <li class="mb-2"><i class="fa fa-certificate me-2 text-warning"></i><strong>License No.:</strong> PJB/LPA/2026/159</li>
                                <li class="mb-2"><i class="fa fa-map-marker-alt me-2 text-warning"></i><strong>Office:</strong> Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318</li>
                                <li class="mb-2"><i class="fa fa-clock me-2 text-warning"></i><strong>Hours:</strong> Mon – Sat, 08:30 – 17:30 (BNT)</li>
                                <li class="mb-2"><i class="fa fa-globe-asia me-2 text-warning"></i><strong>Service Area:</strong> Brunei-Muara, Tutong, Kuala Belait, Seria &amp; Temburong</li>
                                <li class="mb-2"><i class="fa fa-phone me-2 text-warning"></i><a href="tel:+6738927926" class="text-white text-decoration-underline">+673 892 7926</a></li>
                                <li><i class="fa fa-envelope me-2 text-warning"></i><a href="mailto:info@arafaire.com" class="text-white text-decoration-underline">info@arafaire.com</a></li>
                            </ul>
                            <Link href="/enquiry" class="btn btn-light w-100 fw-bold" style="color: #0E4D45;">
                                Enquire About Staffing
                            </Link>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h2 class="h6 fw-bold mb-3" style="color: #0E4D45;">Helpful Next Steps</h2>
                            <div class="d-flex flex-column gap-2 small">
                                <Link href="/lowongan" class="text-decoration-none fw-semibold" style="color: #1D7364;">
                                    <i class="fa fa-arrow-right me-2"></i>Browse Available Jobs in Brunei
                                </Link>
                                <Link href="/panduan" class="text-decoration-none fw-semibold" style="color: #1D7364;">
                                    <i class="fa fa-arrow-right me-2"></i>Read 4-Step Candidate Selection Guide
                                </Link>
                                <Link href="/tentang-kami" class="text-decoration-none fw-semibold" style="color: #1D7364;">
                                    <i class="fa fa-arrow-right me-2"></i>Verify Our Agency Credentials &amp; License
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Section (matches FAQPage JSON-LD) -->
                <div v-if="service.faqs && service.faqs.length" class="card border-0 shadow-sm rounded-4 p-4 p-md-5 mb-5">
                    <h2 class="h4 fw-bold mb-4" style="color: #0E4D45;">Frequently Asked Questions</h2>
                    <div class="row g-4">
                        <div v-for="(faq, idx) in service.faqs" :key="'faq-' + idx" class="col-12">
                            <div class="p-3 rounded-3" style="background: #F4F9F7; border: 1px solid #DDEBE6;">
                                <h3 class="h6 fw-bold mb-2" style="color: #0E4D45;">{{ faq.q }}</h3>
                                <p class="text-muted small mb-0" style="line-height: 1.7;">{{ faq.a }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Other Service Categories -->
                <div>
                    <h2 class="h5 fw-bold mb-3" style="color: #0E4D45;">Explore Other Recruitment Services in Brunei</h2>
                    <div class="row g-3">
                        <div v-for="other in otherServices" :key="other.slug" class="col-md-4">
                            <Link :href="other.path" class="card border-0 shadow-sm rounded-4 p-4 h-100 text-decoration-none">
                                <h3 class="h6 fw-bold mb-2" style="color: #0E4D45;">{{ other.name }}</h3>
                                <p class="text-muted small mb-2">{{ other.subtitle }}</p>
                                <span class="small fw-semibold" style="color: #1D7364;">
                                    Learn more <i class="fa fa-arrow-right ms-1"></i>
                                </span>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </base-layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    service: {
        type: Object,
        required: true,
    },
    otherServices: {
        type: Array,
        default: () => [],
    },
});
</script>
