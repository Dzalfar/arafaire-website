<template>
    <base-layout>
        <Head>
            <title>About Us</title>
            <meta name="description" content="Learn about Arafaire Employment Agency, a licensed Brunei recruitment agency (License No. PJB/LPA/2026/159) established in 2023." head-key="description" />
        </Head>
        <div class="py-4 py-md-5 px-3 text-white text-center" style="background: linear-gradient(135deg, #1D7364 0%, #24413E 100%);">
            <h1 class="fw-bold text-white mb-2">About Arafaire Employment Agency</h1>
            <p class="lead mb-0" style="color: #E3F2E8;">Connecting Talent | Building Futures | Creating Opportunities</p>
        </div>

        <div class="content py-5">
            <div class="container">
                <div class="row align-items-center mb-5 g-4">
                    <div class="col-md-6">
                        <div class="arafaire-hex-wrap" style="height: 320px;">
                            <div class="arafaire-hex-frame h-100">
                                <img src="/images/company/lobby.jpg" alt="Arafaire Office" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <span class="arafaire-pill arafaire-pill--soft mb-3">LICENSE NO. PJB/LPA/2026/159</span>
                        <h2 class="arafaire-section-title h2 mb-3">Trusted Recruitment Agency in Brunei</h2>
                        <p class="text-muted">
                            <strong>Arafaire Employment Agency</strong> specializes in recruiting, training, and placing skilled domestic and commercial workers for households and businesses in Brunei Darussalam.
                        </p>
                        <p class="text-muted">
                            Through our private Client Portal, verified employers can review complete candidate biodata, download CVs, shortlist up to 4 preferred candidates, and coordinate directly with our Admin team via WhatsApp.
                        </p>
                        <div class="p-3 rounded-3 bg-light border small mb-3">
                            <div class="mb-1"><strong>Official Business Name:</strong> Arafaire Employment Agency (Est. 2023)</div>
                            <div class="mb-1"><strong>License No.:</strong> PJB/LPA/2026/159</div>
                            <div class="mb-1"><strong>Office Address:</strong> Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam</div>
                            <div class="mb-1"><strong>Operating Hours:</strong> Monday – Saturday, 08:30 – 17:30 (BNT)</div>
                            <div class="mb-1"><strong>Service Area:</strong> Brunei-Muara, Tutong, Kuala Belait, Seria &amp; Temburong</div>
                            <div><strong>Contact:</strong> <a href="tel:+6738927926">+673 892 7926</a> · <a href="mailto:info@arafaire.com">info@arafaire.com</a></div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <Link href="/layanan" class="btn btn-outline-success btn-sm fw-semibold">Explore Recruitment Services</Link>
                            <Link href="/lowongan" class="btn btn-outline-secondary btn-sm fw-semibold">Available Jobs in Brunei</Link>
                            <Link href="/enquiry" class="btn btn-success btn-sm fw-semibold">Request a Recruitment Consultation</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
