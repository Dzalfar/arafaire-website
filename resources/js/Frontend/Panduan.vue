<template>
    <base-layout title="How It Works - Guide">
        <Head>
            <title>Guide</title>
            <meta name="description" content="4 easy steps to request Client Portal access, review candidate biodata, shortlist workers, and confirm via WhatsApp." head-key="description" />
        </Head>
        <div class="py-4 py-md-5 px-3 text-white text-center" style="background: linear-gradient(135deg, #0E4D45 0%, #1D7364 100%);">
            <h1 class="fw-bold text-white mb-2">Guide to Selecting Candidates</h1>
            <p class="lead mb-0" style="color: #E3F2E8;">4 Easy Steps to Access Our Private Client Portal &amp; Shortlist Candidates</p>
        </div>

        <div class="content py-5" style="background: #F4F9F7;">
            <div class="container">
                <div class="row g-4 mb-5">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; font-size: 20px; background: #0E4D45;">1</div>
                            <h2 class="h5 fw-bold" style="color: #0E4D45;">Send Enquiry / Chat WA</h2>
                            <p class="text-muted small mb-0">Submit a short enquiry form (Name, WhatsApp number, and job requirement) to connect directly with our Brunei Admin team.</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; font-size: 20px; background: #0E4D45;">2</div>
                            <h2 class="h5 fw-bold" style="color: #0E4D45;">Receive Portal Account</h2>
                            <p class="text-muted small mb-0">Our Brunei Admin will confirm your request and send your private portal link, <strong>Username</strong>, and <strong>Password</strong> via WhatsApp.</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; font-size: 20px; background: #0E4D45;">3</div>
                            <h2 class="h5 fw-bold" style="color: #0E4D45;">Login &amp; Select Candidates</h2>
                            <p class="text-muted small mb-0">Log in to the Client Portal to view full biodata, download CV PDFs, and shortlist up to <strong>4 candidates</strong> (valid 3 days from first login).</p>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 shadow-sm border-0 rounded-4 p-4 text-center">
                            <div class="rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold text-white" style="width: 48px; height: 48px; font-size: 20px; background: #198754;">4</div>
                            <h2 class="h5 fw-bold" style="color: #0E4D45;">Confirm via WhatsApp</h2>
                            <p class="text-muted small mb-0">Click <strong>Contact Admin (Send Selection)</strong> in the portal to send your shortlisted candidates directly to our Brunei Admin on WhatsApp.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <Link :href="route('portal.login')" class="btn text-white fw-semibold px-4 py-2 rounded-3" style="background: #0E4D45;">
                        <i class="fa fa-sign-in-alt me-2"></i> Client Portal Login
                    </Link>
                    <Link :href="route('enquiry.create')" class="btn btn-success fw-semibold px-4 py-2 rounded-3">
                        <i class="fab fa-whatsapp me-2"></i> No Account Yet? Chat WA &amp; Request Access
                    </Link>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
</script>
