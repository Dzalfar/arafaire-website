<template>
    <base-layout>
        <Head>
            <title>Home - Arafaire Employment Agency</title>
        </Head>

        <!-- 6.2 HERO SECTION -->
        <section class="arafaire-bg-cream position-relative overflow-hidden py-5">
            <div class="arafaire-dots position-absolute top-0 start-0 m-3 d-none d-md-block"></div>
            <div class="container py-lg-4 position-relative" style="z-index: 2;">
                <div class="row align-items-center g-5">
                    <div class="col-12 col-lg-6" data-reveal>
                        <img src="/images/logo/logo-arafaire.png" alt="Arafaire Employment Agency" style="height: 58px; width: auto; object-fit: contain;" class="mb-4" />
                        <div class="text-uppercase fw-bold small mb-2" style="color: #1D7364; letter-spacing: 0.2em;">
                            Company Profile · Connecting Talent · Building Futures
                        </div>
                        <h1 class="arafaire-section-title display-4 fw-bold mb-3" style="line-height: 1.05;">
                            Connecting<br />Talent
                        </h1>
                        <p class="fs-5 mb-4" style="color: #5F7A75; max-width: 520px;">
                            Reliable recruitment for households, families, and businesses in Brunei Darussalam — from candidate selection to arrival and aftercare.
                        </p>
                        <div class="mb-4">
                            <span class="arafaire-pill small">PJB/LPA/2026/159</span>
                        </div>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#services" class="arafaire-btn arafaire-btn-primary">
                                Our Services <i class="fa fa-arrow-down ms-1"></i>
                            </a>
                            <Link :href="route('lowongan')" class="arafaire-btn arafaire-btn-outline">
                                <i class="fa fa-users me-1"></i> Find Candidates
                            </Link>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6" data-reveal>
                        <div class="arafaire-hex-wrap" style="height: 390px;">
                            <div class="arafaire-hex-frame h-100">
                                <img src="/images/company/lobby.jpg" alt="Arafaire Employment Agency Lobby" loading="lazy" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.3 ABOUT US -->
        <section id="about" class="arafaire-bg-mint-soft py-5 position-relative overflow-hidden">
            <div class="container py-lg-4">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-12 col-lg-7" data-reveal>
                        <span class="arafaire-pill arafaire-pill--soft mb-3">ABOUT US</span>
                        <h2 class="arafaire-section-title h1 mb-4">Trusted Recruitment Partner in Brunei</h2>
                        <div class="arafaire-panel-diagonal shadow">
                            <p class="mb-3" style="text-align: justify; line-height: 1.75;">
                                <strong>Arafaire Employment Agency</strong> is a Brunei-based recruitment agency established in 2023 and officially licensed on 28 October 2026 under License No. <strong>PJB/LPA/2026/159</strong>.
                            </p>
                            <p class="mb-3" style="text-align: justify; line-height: 1.75;">
                                We serve households, families, and businesses with trained, verified, and dependable personnel—including Domestic Helpers, Elderly Care Assistants, Waiters, Drivers, and Skilled Workers.
                            </p>
                            <p class="mb-0" style="text-align: justify; line-height: 1.75;">
                                Our dedicated team manages the entire placement journey seamlessly: from candidate screening and interviews, documentation and visa processing, arrival arrangements, to ongoing aftercare support.
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5" data-reveal>
                        <div class="arafaire-hex-wrap" style="height: 360px;">
                            <div class="arafaire-hex-frame h-100">
                                <img src="/images/company/receptionist.jpg" alt="Arafaire Receptionist" loading="lazy" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.4 VISION & MISSION -->
        <section class="arafaire-bg-cream py-5">
            <div class="container py-lg-4">
                <div class="row align-items-center g-5">
                    <div class="col-12 col-lg-6" data-reveal>
                        <div class="mb-4">
                            <span class="arafaire-pill mb-3">OUR VISION</span>
                            <p class="fs-5 mb-0" style="color: #24413E; line-height: 1.7;">
                                To be the most trusted and preferred employment agency in Brunei Darussalam, known for integrity, care, and lasting partnerships between employers and workers.
                            </p>
                        </div>
                        <div class="pt-3 border-top" style="border-color: rgba(168, 213, 181, 0.6) !important;">
                            <span class="arafaire-pill mb-3">OUR MISSION</span>
                            <p class="fs-5 mb-0" style="color: #24413E; line-height: 1.7;">
                                To connect families and businesses with capable, well-prepared talent through transparent selection, thorough pre-placement briefing, compliant documentation, and responsive aftercare.
                            </p>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6" data-reveal>
                        <div class="arafaire-hex-wrap" style="height: 350px;">
                            <div class="arafaire-hex-frame h-100">
                                <img src="/images/company/branding-laptop.jpg" alt="Arafaire Branding & Operations" loading="lazy" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.5 SERVICES -->
        <section id="services" class="arafaire-bg-mint-soft py-5">
            <div class="container py-lg-4">
                <div class="text-center mb-5" data-reveal>
                    <span class="arafaire-pill mb-3"><i class="fa fa-briefcase me-2"></i>RECRUITMENT SERVICES</span>
                    <h2 class="arafaire-section-title h1 mb-2">Comprehensive Manpower Solutions</h2>
                    <p class="mb-0" style="color: #5F7A75;">Tailored placement for households, families, and commercial establishments</p>
                </div>

                <div class="row g-4 mb-5">
                    <div v-for="(srv, idx) in recruitmentServices" :key="'rec-' + idx" class="col-12 col-sm-6 col-lg-3" data-reveal>
                        <div class="arafaire-card text-center h-100 d-flex flex-column align-items-center">
                            <div class="arafaire-icon-circle mb-4">
                                <i :class="srv.icon" class="fa-2x"></i>
                            </div>
                            <span class="arafaire-pill--soft mb-3">{{ srv.title }}</span>
                            <p class="small mb-0" style="color: #5F7A75;">{{ srv.desc }}</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mb-4 pt-3" data-reveal>
                    <span class="arafaire-pill arafaire-pill--soft mb-2">OUR SUPPORT SERVICES</span>
                    <h3 class="arafaire-section-title h2 mb-0">End-to-End Employer &amp; Worker Support</h3>
                </div>

                <div class="row g-4">
                    <div v-for="(sup, idx) in supportServices" :key="'sup-' + idx" class="col-12 col-sm-6 col-lg-3" data-reveal>
                        <div class="arafaire-card text-center h-100 d-flex flex-column align-items-center">
                            <div class="arafaire-icon-circle mb-4">
                                <i :class="sup.icon" class="fa-2x"></i>
                            </div>
                            <span class="arafaire-pill--soft mb-3">{{ sup.title }}</span>
                            <p class="small mb-0" style="color: #5F7A75;">{{ sup.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- LIVE CATALOG: KATEGORI JOB & CALON PEKERJA TERSEDIA -->
        <section class="arafaire-bg-cream py-5" v-if="(jobs && jobs.length > 0) || (pekerjaTerbaru && pekerjaTerbaru.length > 0)">
            <div class="container py-lg-4">
                <!-- Kategori Job Tersedia -->
                <div class="mb-5" v-if="jobs && jobs.length > 0" data-reveal>
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 mb-4">
                        <div>
                            <span class="arafaire-pill arafaire-pill--soft mb-2">JOB CATEGORIES</span>
                            <h2 class="arafaire-section-title h2 mb-1">Pilih Kategori Job yang Dibutuhkan</h2>
                            <p class="mb-0" style="color: #5F7A75;">Klik kategori Job untuk melihat foto &amp; profil calon pekerja yang tersedia</p>
                        </div>
                        <Link :href="route('lowongan')" class="arafaire-btn arafaire-btn-outline py-2 px-4">
                            Semua Job <i class="fa fa-arrow-right ms-1"></i>
                        </Link>
                    </div>

                    <div class="row g-4">
                        <div v-for="job in jobs" :key="job.id" class="col-12 col-md-6 col-lg-3">
                            <div class="arafaire-card p-0 overflow-hidden h-100 d-flex flex-column">
                                <img :src="job.foto || '/images/placeholder.png'" class="w-100" style="height: 165px; object-fit: cover;" :alt="job.posisi" loading="lazy" />
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <h5 class="fw-bold mb-1" style="color: #24413E;">{{ job.posisi }}</h5>
                                    <p class="small mb-3 flex-grow-1" style="color: #5F7A75;">{{ job.deskripsi ? job.deskripsi.substring(0, 90) + '...' : '' }}</p>
                                    <div class="mb-3">
                                        <span class="arafaire-pill--soft">
                                            Available Position
                                        </span>
                                    </div>
                                    <Link :href="route('enquiry.create')" class="arafaire-btn arafaire-btn-primary w-100 py-2">
                                        Enquire Now <i class="fa fa-chevron-right ms-1"></i>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Calon Pekerja Terbaru -->
                <div class="pt-4 border-top" style="border-color: rgba(168, 213, 181, 0.5) !important;" v-if="pekerjaTerbaru && pekerjaTerbaru.length > 0" data-reveal>
                    <div class="mb-4">
                        <span class="arafaire-pill arafaire-pill--soft mb-2">AVAILABLE CANDIDATES</span>
                        <h2 class="arafaire-section-title h2 mb-1">Calon Pekerja Siap Kerja</h2>
                        <p class="mb-0" style="color: #5F7A75;">Kandidat terbaru yang telah terverifikasi dan siap dipilih oleh majikan</p>
                    </div>
                    <div class="row g-4">
                        <div v-for="item in pekerjaTerbaru" :key="item.id" class="col-12 col-md-6 col-lg-4">
                            <div class="arafaire-card p-0 overflow-hidden h-100">
                                <div class="row g-0 h-100">
                                    <div class="col-12 col-sm-5">
                                        <img :src="item.foto || '/images/placeholder.png'" class="w-100 h-100" style="object-fit: cover; min-height: 200px; max-height: 240px;" :alt="item.nama" loading="lazy" />
                                    </div>
                                    <div class="col-12 col-sm-7">
                                        <div class="p-3 d-flex flex-column h-100">
                                            <span class="arafaire-pill--soft align-self-start mb-2" style="font-size: 0.75rem;">{{ item.lowongan?.posisi || 'Worker' }}</span>
                                            <h6 class="fw-bold mb-1" style="color: #24413E;">{{ item.nama }}</h6>
                                            <div class="small mb-1" style="color: #5F7A75;"><i class="fa fa-user me-1"></i> {{ item.umur_hitung }} Thn ({{ item.status_perkawinan }})</div>
                                            <div class="small mb-1" style="color: #5F7A75;"><i class="fa fa-map-marker-alt me-1"></i> {{ item.tempat_lahir }}</div>
                                            <div class="small mb-3" style="color: #5F7A75;"><i class="fa fa-graduation-cap me-1"></i> {{ item.pendidikan_terakhir || '-' }}</div>
                                            <div class="mt-auto">
                                                <Link :href="route('pekerja.detail', item.id)" class="arafaire-btn arafaire-btn-outline w-100 py-1 small">
                                                    Pilih / Lihat Profil
                                                </Link>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.6 RECRUITMENT PROCESS -->
        <section id="process" class="arafaire-bg-mint-soft py-5">
            <div class="container py-lg-4">
                <div class="text-center mb-5" data-reveal>
                    <span class="arafaire-pill mb-3">YOUR RECRUITMENT PROCESS</span>
                    <h2 class="arafaire-section-title h2 mb-2">6 Simple Steps to Your Ideal Candidate</h2>
                    <p class="mb-0" style="color: #5F7A75;">A simple step-by-step journey from your enquiry to aftercare</p>
                </div>

                <div class="row g-3 align-items-stretch">
                    <div v-for="(step, idx) in processSteps" :key="idx" class="col-12 col-md-4 col-lg-2" data-reveal>
                        <div class="arafaire-card p-3 text-center h-100 d-flex flex-column align-items-center" style="border: 1.5px solid #A8D5B5;">
                            <span class="arafaire-pill py-1 px-3 small mb-3" style="font-size: 0.75rem;">STEP {{ idx + 1 }}</span>
                            <div class="arafaire-icon-circle mb-3" style="width: 60px; height: 60px;">
                                <i :class="step.icon" class="fa-lg"></i>
                            </div>
                            <h6 class="fw-bold mb-2" style="color: #24413E;">{{ step.title }}</h6>
                            <p class="small mb-0" style="color: #5F7A75;">{{ step.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.7 WHY CHOOSE ARAFAIRE -->
        <section id="why-us" class="arafaire-bg-cream py-5">
            <div class="container py-lg-4">
                <div class="text-center mb-5" data-reveal>
                    <span class="arafaire-pill arafaire-pill--soft mb-2">WHY CHOOSE US</span>
                    <h2 class="arafaire-section-title h1 mb-0">Why Choose Arafaire</h2>
                </div>

                <div class="row g-4">
                    <div v-for="(item, idx) in whyChoosePoints" :key="idx" class="col-12 col-md-6" data-reveal>
                        <div class="arafaire-card h-100 d-flex align-items-start gap-3">
                            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #1A9B64; color: #fff;">
                                <i class="fa fa-check"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #24413E;">{{ item.title }}</h5>
                                <p class="small mb-0" style="color: #5F7A75;">{{ item.desc }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.8 OUR COMMITMENT -->
        <section class="arafaire-bg-mint-soft py-5">
            <div class="container py-lg-4">
                <div class="row align-items-center g-5">
                    <div class="col-12 col-lg-6" data-reveal>
                        <span class="arafaire-pill mb-3">OUR COMMITMENT</span>
                        <h2 class="arafaire-section-title h2 mb-4">Dedicated to Long-Term Harmony</h2>

                        <div class="arafaire-card mb-3 d-flex align-items-start gap-3">
                            <div class="arafaire-icon-circle flex-shrink-0" style="width: 56px; height: 56px;">
                                <i class="fa fa-handshake fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #24413E;">Building Connections, Trust &amp; Lasting Relationships</h5>
                                <p class="small mb-0" style="color: #5F7A75;">We focus on matching personality, skills, and household expectations so both employer and worker feel supported.</p>
                            </div>
                        </div>

                        <div class="arafaire-card d-flex align-items-start gap-3">
                            <div class="arafaire-icon-circle flex-shrink-0" style="width: 56px; height: 56px;">
                                <i class="fa fa-heart fa-lg"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #24413E;">Here For You, Every Step of the Way</h5>
                                <p class="small mb-0" style="color: #5F7A75;">From initial consultation to post-arrival follow-up, our team remains accessible whenever guidance is needed.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6" data-reveal>
                        <div class="arafaire-hex-wrap" style="height: 360px;">
                            <div class="arafaire-hex-frame h-100">
                                <img src="/images/company/office.jpg" alt="Arafaire Consultation Room" loading="lazy" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.9 CORE VALUES -->
        <section class="arafaire-bg-cream py-5">
            <div class="container py-lg-4">
                <div class="arafaire-section-banner mb-5 text-center text-md-start" data-reveal>
                    <h2 class="h2 fw-bold">Core Values</h2>
                    <p class="mb-0 small" style="color: #E3F2E8;">The principles that guide every placement we make</p>
                </div>

                <div class="row g-4">
                    <div v-for="(val, idx) in coreValues" :key="idx" class="col-12 col-sm-6 col-lg-3" data-reveal>
                        <div class="arafaire-card text-center h-100">
                            <div class="arafaire-icon-circle mx-auto mb-3">
                                <i :class="val.icon" class="fa-2x"></i>
                            </div>
                            <h5 class="fw-bold mb-2" style="color: #1D7364;">{{ val.title }}</h5>
                            <p class="small mb-0" style="color: #5F7A75;">{{ val.desc }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 6.10 CONTACT & ENQUIRY (USES SYSTEM WHATSAPP NUMBER) -->
        <section id="contact" class="arafaire-bg-mint-soft py-5">
            <div class="container py-lg-4">
                <div class="row g-4 align-items-stretch">
                    <div class="col-12 col-lg-5" data-reveal>
                        <div class="h-100 rounded-4 p-4 text-white d-flex flex-column justify-content-between" style="background-color: #1D7364; box-shadow: 0 10px 30px rgba(36, 65, 62, 0.16);">
                            <div>
                                <span class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill fw-bold">CONTACT US</span>
                                <h3 class="fw-bold text-white mb-3">Get in Touch With Arafaire</h3>
                                <p class="small mb-4" style="color: #E3F2E8;">
                                    Speak directly with our Admin team via WhatsApp or visit our office in Brunei Darussalam.
                                </p>

                                <div class="d-flex flex-column gap-3 small">
                                    <a :href="systemWaLink" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-none d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fab fa-whatsapp"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">WhatsApp Admin (System)</div>
                                            <strong>+{{ cleanAdminWa }}</strong>
                                        </div>
                                    </a>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fab fa-instagram"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Instagram</div>
                                            <strong>Arafaire_Employment_Agency</strong>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fab fa-facebook"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Facebook</div>
                                            <strong>Arafaire Employment Agency</strong>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fa fa-map-marker-alt"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Office Address</div>
                                            <span>Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei Muara BE1318, Brunei Darussalam</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7" data-reveal>
                        <div class="arafaire-card h-100">
                            <h3 class="arafaire-section-title h4 mb-1">Send a Quick Enquiry</h3>
                            <p class="small mb-4" style="color: #5F7A75;">Your enquiry will be directed straight to our Admin WhatsApp.</p>

                            <el-form label-position="top" @submit.prevent="submitEnquiry">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <el-form-item label="Your Name" required>
                                            <el-input v-model="enquiry.name" placeholder="Enter your full name" size="large" />
                                        </el-form-item>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <el-form-item label="Phone / WhatsApp Number" required>
                                            <el-input v-model="enquiry.phone" placeholder="e.g. +673 / 0812..." size="large" />
                                        </el-form-item>
                                    </div>
                                    <div class="col-12">
                                        <el-form-item label="Service Needed" required>
                                            <el-select v-model="enquiry.service" class="w-100" size="large">
                                                <el-option label="Domestic Helper / ART" value="Domestic Helper" />
                                                <el-option label="Elderly Care Assistant" value="Elderly Care Assistant" />
                                                <el-option label="Skilled & General Worker (Driver / Waiter)" value="Skilled & General Worker" />
                                                <el-option label="Other / General Consultation" value="Other" />
                                            </el-select>
                                        </el-form-item>
                                    </div>
                                    <div class="col-12">
                                        <el-form-item label="Message (Optional)">
                                            <el-input v-model="enquiry.message" type="textarea" :rows="3" placeholder="Tell us about your requirements..." />
                                        </el-form-item>
                                    </div>
                                </div>
                                <input v-model="enquiry.website" type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" />
                                <button type="submit" class="arafaire-btn arafaire-btn-primary mt-2 w-100 w-sm-auto" :disabled="submittingEnquiry">
                                    <i class="fab fa-whatsapp"></i> {{ submittingEnquiry ? 'Sending...' : 'Send Enquiry via WhatsApp' }}
                                </button>
                            </el-form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </base-layout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

defineProps({
    banner: { type: Array, default: () => [] },
    jobs: { type: Array, default: () => [] },
    pekerjaTerbaru: { type: Array, default: () => [] },
});

const page = usePage();

const cleanAdminWa = computed(() => {
    const rawWa = page.props.admin_wa || '6281234567890';
    let clean = String(rawWa).replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '62' + clean.substring(1);
    }
    return clean;
});

const systemWaLink = computed(() => {
    const text = encodeURIComponent('Hello Admin ARAFAIRE, I would like to enquire about your recruitment services.');
    return `https://wa.me/${cleanAdminWa.value}?text=${text}`;
});

const submittingEnquiry = ref(false);
const enquiry = ref({
    name: '',
    phone: '',
    service: 'Domestic Helper',
    message: '',
    website: '',
});

const submitEnquiry = async () => {
    if (!enquiry.value.name || !enquiry.value.phone) {
        ElMessage.warning('Please enter your name and phone / WhatsApp number.');
        return;
    }

    submittingEnquiry.value = true;
    try {
        const res = await axios.post('/enquiry', {
            name: enquiry.value.name,
            phone: enquiry.value.phone,
            need_type: enquiry.value.service,
            note: enquiry.value.message,
            website: enquiry.value.website,
        });

        ElMessage.success('Enquiry saved! Opening WhatsApp...');
        if (res.data?.wa_url) {
            window.open(res.data.wa_url, '_blank');
        }
        enquiry.value.name = '';
        enquiry.value.phone = '';
        enquiry.value.message = '';
    } catch (err) {
        const msg = err?.response?.data?.message || 'Failed to submit enquiry. Please try again.';
        ElMessage.error(msg);
    } finally {
        submittingEnquiry.value = false;
    }
};

const recruitmentServices = [
    { icon: 'fa fa-home', title: 'Domestic Helper', desc: 'Trained household helpers skilled in cleaning, laundry, cooking, and daily home care.' },
    { icon: 'fa fa-user-nurse', title: 'Elderly Care Assistants', desc: 'Patient, attentive caregivers experienced in supporting elderly family members.' },
    { icon: 'fa fa-hard-hat', title: 'Skilled & General Workers', desc: 'Reliable drivers, waiters, hospitality staff, and general workers for businesses.' },
    { icon: 'fa fa-file-signature', title: 'Documentation & Visa', desc: 'Complete handling of work permits, medical clearances, and legal documentation.' },
];

const supportServices = [
    { icon: 'fa fa-comments', title: 'Interview Support', desc: 'Arranged video or in-person interviews so you can assess candidates directly.' },
    { icon: 'fa fa-plane-arrival', title: 'Arrival Arrangements', desc: 'Airport pickup, welcoming coordination, and smooth handover to your home or business.' },
    { icon: 'fa fa-hands-helping', title: 'Aftercare Support', desc: 'Continuous follow-up and mediation support after placement begins.' },
    { icon: 'fa fa-chalkboard-teacher', title: 'Pre-Placement Briefing', desc: '2–3 days orientation covering local culture, expectations, and house rules.' },
];

const processSteps = [
    { icon: 'fa fa-clipboard-list', title: 'Understands Your Needs', desc: 'Share your household or business requirements with us.' },
    { icon: 'fa fa-search', title: 'Find Suitable Candidates', desc: 'We shortlist verified profiles matching your criteria.' },
    { icon: 'fa fa-video', title: 'Interview & Selection', desc: 'Review biodata and interview your preferred candidates.' },
    { icon: 'fa fa-passport', title: 'Documentation & Visa', desc: 'We manage permits, medical checks, and travel papers.' },
    { icon: 'fa fa-plane', title: 'Arrival Arrangement', desc: 'Coordinated arrival and pre-placement orientation.' },
    { icon: 'fa fa-headset', title: 'Aftercare Support', desc: 'Ongoing check-ins for a smooth working relationship.' },
];

const whyChoosePoints = [
    { title: 'Officially Licensed Agency', desc: 'Registered and licensed in Brunei Darussalam under License No. PJB/LPA/2026/159.' },
    { title: 'Verified & Screened Candidates', desc: 'Every candidate undergoes background verification, skill assessment, and medical checks.' },
    { title: 'Transparent Selection Process', desc: 'View detailed candidate profiles, work experience, and language skills upfront.' },
    { title: 'Pre-Placement Orientation', desc: '2–3 day briefing ensures workers understand Brunei culture and workplace expectations.' },
    { title: 'End-to-End Documentation', desc: 'Hassle-free handling of contracts, visas, and regulatory approvals.' },
    { title: 'Responsive Aftercare', desc: 'Dedicated support team ready to assist employers and workers post-arrival.' },
    { title: 'Tailored Matching', desc: 'Personalized candidate recommendations aligned with your family or business needs.' },
    { title: 'Direct WhatsApp Access', desc: 'Fast, clear communication directly with our Admin team without complicated steps.' },
];

const coreValues = [
    { icon: 'fa fa-shield-alt', title: 'Integrity', desc: 'Honest, ethical practices in every placement and agreement.' },
    { icon: 'fa fa-handshake', title: 'Trust', desc: 'Building confidence through transparency and dependable service.' },
    { icon: 'fa fa-award', title: 'Professionalism', desc: 'High standards in screening, documentation, and communication.' },
    { icon: 'fa fa-clock', title: 'Reliability', desc: 'Consistent support from your first enquiry to ongoing aftercare.' },
];

let observer = null;
onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                }
            });
        },
        { threshold: 0.12 }
    );
    document.querySelectorAll('[data-reveal]').forEach((el) => observer.observe(el));
});

onUnmounted(() => {
    if (observer) observer.disconnect();
});
</script>
