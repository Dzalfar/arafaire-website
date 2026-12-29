<template>
    <base-layout>
        <Head>
            <title>Recruitment Services in Brunei | Domestic Helpers, Caregivers, Drivers &amp; Hospitality</title>
            <meta name="description" content="Explore licensed manpower and recruitment services in Brunei Darussalam: Domestic Helpers, Caregivers, Drivers, and Hospitality Staff by Arafaire Employment Agency." head-key="description" />
        </Head>

        <div class="py-4 py-md-5 px-3 text-white text-center" style="background: linear-gradient(135deg, #1D7364 0%, #24413E 100%);">
            <h1 class="fw-bold text-white mb-2">Recruitment Services in Brunei Darussalam</h1>
            <p class="lead mb-0" style="color: #E3F2E8;">Comprehensive Manpower Solutions for Households &amp; Businesses · License No. PJB/LPA/2026/159</p>
        </div>

        <div class="content py-5">
            <div class="container">
                <div class="row g-4 mb-5">
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 p-4 text-center d-flex flex-column">
                            <i class="fa fa-home fa-3x mb-3" style="color: #114455;"></i>
                            <h2 class="h5 fw-bold">Domestic Helper</h2>
                            <p class="text-muted small mb-3 flex-grow-1">Trained household helpers skilled in cleaning, laundry, cooking, and daily home care across Brunei.</p>
                            <Link href="/layanan/domestic-helpers" class="btn btn-sm btn-outline-success fw-semibold">
                                Domestic helper options in Brunei
                            </Link>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 p-4 text-center d-flex flex-column">
                            <i class="fa fa-child fa-3x mb-3" style="color: #b01818;"></i>
                            <h2 class="h5 fw-bold">Baby Sitter &amp; Caregiver</h2>
                            <p class="text-muted small mb-3 flex-grow-1">Patient, attentive caregivers experienced in childcare and supporting elderly family members.</p>
                            <Link href="/layanan/caregivers" class="btn btn-sm btn-outline-success fw-semibold">
                                Caregiver recruitment in Brunei
                            </Link>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 p-4 text-center d-flex flex-column">
                            <i class="fa fa-utensils fa-3x mb-3" style="color: #114455;"></i>
                            <h2 class="h5 fw-bold">Waiters &amp; Hospitality</h2>
                            <p class="text-muted small mb-3 flex-grow-1">Reliable hospitality, restaurant, barista, and service staff with strong communication skills.</p>
                            <Link href="/layanan/hospitality-staff" class="btn btn-sm btn-outline-success fw-semibold">
                                Hospitality staffing in Brunei
                            </Link>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 p-4 text-center d-flex flex-column">
                            <i class="fa fa-car fa-3x mb-3" style="color: #b01818;"></i>
                            <h2 class="h5 fw-bold">Driver</h2>
                            <p class="text-muted small mb-3 flex-grow-1">Experienced, licensed drivers for private households and corporate operations in Brunei.</p>
                            <Link href="/layanan/drivers" class="btn btn-sm btn-outline-success fw-semibold">
                                Private &amp; corporate drivers
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Trust Signal, Screening Process & Internal CTAs -->
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #F4F9F7; border: 1px solid #DDEBE6 !important;">
                    <div class="row g-4 align-items-center">
                        <div class="col-lg-8">
                            <h2 class="h4 fw-bold mb-2" style="color: #0E4D45;">Licensed, Transparent Recruitment in Brunei Darussalam</h2>
                            <p class="text-muted small mb-3" style="line-height: 1.7;">
                                <strong>Arafaire Employment Agency</strong> (License No. <strong>PJB/LPA/2026/159</strong>) operates from Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318 (Mon – Sat, 08:30 – 17:30 BNT). Every candidate undergoes identity verification, skill screening, medical clearance, and 1–2 days pre-placement orientation.
                            </p>
                            <div class="d-flex flex-wrap gap-3 small">
                                <Link href="/lowongan" class="fw-semibold text-decoration-none" style="color: #0E4D45;">
                                    <i class="fa fa-briefcase me-1"></i> View Available Jobs in Brunei
                                </Link>
                                <Link href="/panduan" class="fw-semibold text-decoration-none" style="color: #0E4D45;">
                                    <i class="fa fa-book me-1"></i> Candidate Selection Guide
                                </Link>
                                <Link href="/tentang-kami" class="fw-semibold text-decoration-none" style="color: #0E4D45;">
                                    <i class="fa fa-certificate me-1"></i> About &amp; License Verification
                                </Link>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <Link href="/enquiry" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background: #0E4D45;">
                                <i class="fab fa-whatsapp me-2"></i> Request a Recruitment Consultation
                            </Link>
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
