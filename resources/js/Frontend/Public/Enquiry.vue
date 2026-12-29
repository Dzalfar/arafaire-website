<template>
    <base-layout title="Enquiry & Client Portal Access">
        <Head>
            <title>Contact &amp; Enquiry</title>
            <meta name="description" content="Submit a recruitment enquiry or contact Arafaire Employment Agency in Kiarong, Brunei Darussalam via WhatsApp, phone, or email." head-key="description" />
        </Head>
        <section class="py-5" style="min-height: 80vh; background: linear-gradient(180deg, #F4F9F7 0%, #FFFFFF 100%);">
            <div class="container py-2 py-md-4">
                <div class="row g-4 align-items-stretch justify-content-center">
                    <div class="col-12 col-lg-5">
                        <div class="h-100 rounded-4 p-4 text-white d-flex flex-column justify-content-between" style="background-color: #0E4D45; box-shadow: 0 10px 30px rgba(14, 77, 69, 0.16);">
                            <div>
                                <span class="badge bg-white text-dark mb-3 px-3 py-2 rounded-pill fw-bold">CLIENT ACCESS REQUEST</span>
                                <h1 class="h3 fw-bold text-white mb-3">Consultation &amp; Candidate Catalog Access</h1>
                                <p class="small mb-4" style="color: #E3F2E8;">
                                    Complete the enquiry form to contact Arafaire Admin via WhatsApp and receive your private Client Portal access.
                                </p>

                                <div class="d-flex flex-column gap-3 small">
                                    <a :href="systemWaLink" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-none d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fab fa-whatsapp"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">WhatsApp Admin (Brunei)</div>
                                            <strong>+{{ cleanAdminWa }}</strong>
                                        </div>
                                    </a>
                                    <a href="tel:+6738927926" class="text-white text-decoration-none d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fa fa-phone"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Telephone</div>
                                            <strong>+673 892 7926</strong>
                                        </div>
                                    </a>
                                    <a href="mailto:info@arafaire.com" class="text-white text-decoration-none d-flex align-items-center gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fa fa-envelope"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Email</div>
                                            <strong>info@arafaire.com</strong>
                                        </div>
                                    </a>
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fa fa-map-marker-alt"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Licensed Office (PJB/LPA/2026/159)</div>
                                            <span>Unit No.9, Block A, 2nd Floor, Simpang 188, Jalan Babu Raja, Kiarong, Brunei-Muara BE1318, Brunei Darussalam · Mon–Sat 08:30–17:30</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: rgba(255,255,255,0.16);">
                                            <i class="fa fa-shield-alt"></i>
                                        </span>
                                        <div>
                                            <div class="text-white-50" style="font-size: 11px;">Privacy &amp; Security</div>
                                            <span>Portal accounts remain active temporarily after first login to protect candidate privacy.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top border-white border-opacity-25 small">
                                Already have a client account?
                                <Link :href="route('portal.login')" class="fw-bold text-decoration-underline ms-1" style="color: #D4AF37;">
                                    Login here
                                </Link>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-7">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 h-100" style="border: 1px solid #DDEBE6 !important;">
                            <h2 class="h4 fw-bold mb-1" style="color: #0E4D45;">Send Enquiry to Admin</h2>
                            <p class="small text-muted mb-4">Your enquiry will be saved and directed straight to Arafaire Admin on WhatsApp.</p>

                            <el-form label-position="top" toolname="submit_client_enquiry" tooldescription="Submit a recruitment enquiry to Arafaire Employment Agency Admin via WhatsApp" @submit.prevent="submitEnquiry">
                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <el-form-item label="Full Name" required>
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
                                                <el-option label="Domestic Helper" value="Domestic Helper" />
                                                <el-option label="Elderly Care Assistant" value="Elderly Care Assistant" />
                                                <el-option label="Skilled & General Worker (Driver / Waiter)" value="Skilled & General Worker" />
                                                <el-option label="Other / General Consultation" value="Other" />
                                            </el-select>
                                        </el-form-item>
                                    </div>
                                    <div class="col-12">
                                        <el-form-item label="Additional Notes (Optional)">
                                            <el-input v-model="enquiry.message" type="textarea" :rows="3" placeholder="Tell us about your household or business requirements..." />
                                        </el-form-item>
                                    </div>
                                </div>
                                <input v-model="enquiry.website" type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" />
                                <button type="submit" class="btn text-white fw-semibold px-4 py-2 mt-2 w-100 w-sm-auto" style="background: #0E4D45;" :disabled="submitting">
                                    <i class="fab fa-whatsapp me-1"></i> {{ submitting ? 'Sending...' : 'Send Enquiry via WhatsApp' }}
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
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const page = usePage();

const cleanAdminWa = computed(() => {
    const rawWa = page.props.admin_wa || '6738927926';
    let clean = String(rawWa).replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '62' + clean.substring(1);
    }
    return clean;
});

const systemWaLink = computed(() => {
    const text = encodeURIComponent('Hello Admin ARAFAIRE, I would like to request access to the Client Portal.');
    return `https://wa.me/${cleanAdminWa.value}?text=${text}`;
});

const submitting = ref(false);
const enquiry = ref({
    name: '',
    phone: '',
    service: 'Domestic Helper',
    message: '',
    website: '',
});

const submitEnquiry = async () => {
    if (!enquiry.value.name || !enquiry.value.phone) {
        ElMessage.warning('Please enter your full name and WhatsApp number.');
        return;
    }

    submitting.value = true;
    try {
        const res = await axios.post(route('enquiry.store'), {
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
        submitting.value = false;
    }
};
</script>
