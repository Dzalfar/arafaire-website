<template>
    <base-layout>
        <Head>
            <title>Available Jobs in Brunei — Domestic Helpers, Caregivers, Drivers &amp; Hospitality</title>
            <meta name="description" content="Browse open job categories and available manpower positions in Brunei Darussalam managed by Arafaire Employment Agency (License No. PJB/LPA/2026/159)." head-key="description" />
        </Head>

        <!-- Hero Banner -->
        <div class="mb-4 p-4 p-md-5 w-100" style="background: linear-gradient(135deg, #0E4D45 0%, #1D7364 100%);">
            <div class="text-center text-white">
                <h1 class="fs-2 fw-bold mb-2 text-white">Available Jobs &amp; Manpower Categories in Brunei</h1>
                <p class="lead mb-3" style="color: #E3F2E8;">Browse open positions managed by Arafaire Employment Agency (License No. PJB/LPA/2026/159)</p>
                <div class="d-flex justify-content-center flex-wrap gap-2 small">
                    <Link href="/layanan/domestic-helpers" class="badge bg-white text-dark text-decoration-none px-3 py-2">Domestic helper options in Brunei</Link>
                    <Link href="/layanan/caregivers" class="badge bg-white text-dark text-decoration-none px-3 py-2">Caregiver recruitment</Link>
                    <Link href="/layanan/drivers" class="badge bg-white text-dark text-decoration-none px-3 py-2">Drivers in Brunei</Link>
                    <Link href="/layanan/hospitality-staff" class="badge bg-white text-dark text-decoration-none px-3 py-2">Hospitality staff</Link>
                </div>
            </div>
        </div>

        <div class="content pb-5">
            <div class="container">
                <!-- Job Search Filter -->
                <div class="block rounded shadow-sm mb-4">
                    <div class="block-content p-3">
                        <div class="row g-3 align-items-center">
                            <div class="col-md-9">
                                <el-input v-model="search" placeholder="Search job category (e.g. Domestic Helper, Waiter, Baby Sitter, Driver)..." size="large" clearable>
                                    <template #prefix>
                                        <i class="fa fa-search"></i>
                                    </template>
                                </el-input>
                            </div>
                            <div class="col-md-3">
                                <el-button type="primary" size="large" class="w-100" @click="search = ''" plain>
                                    <i class="fa fa-refresh me-1"></i> Reset Search
                                </el-button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Job Categories Grid -->
                <div v-if="filteredJobs.length === 0" class="text-center py-5 bg-white rounded shadow-sm">
                    <i class="fa fa-briefcase fa-3x text-muted mb-3"></i>
                    <h2 class="h4 text-muted">No available jobs found</h2>
                </div>

                <div v-else class="row">
                    <div v-for="job in filteredJobs" :key="job.id" class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                            <div class="position-relative">
                                <img :src="job.foto || '/images/placeholder.png'" class="w-100" style="height: 210px; object-fit: cover;" :alt="job.posisi" />
                                <div class="position-absolute top-0 end-0 p-3">
                                    <el-tag type="success" effect="dark" size="large">
                                        Available
                                    </el-tag>
                                </div>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h2 class="h4 card-title fw-bold mb-1" style="color: #0E4D45;">{{ job.posisi }}</h2>
                                <p class="text-muted small mb-2">
                                    <i class="fa fa-map-marker-alt me-1"></i> {{ job.lokasi || 'Brunei Darussalam' }}
                                    <span v-if="job.updated_at" class="ms-2">· Updated {{ formatDate(job.updated_at) }}</span>
                                </p>
                                <p class="text-muted small mb-3 flex-grow-1">
                                    {{ job.deskripsi }}
                                </p>
                                <div class="mb-3" v-if="job.skill">
                                    <small class="text-muted fw-semibold d-block mb-1">Key Skills:</small>
                                    <div class="bg-light text-dark border rounded-2 px-2 py-1 small" style="white-space: pre-line;">{{ job.skill }}</div>
                                </div>
                                <Link :href="route('enquiry.create')" class="arafaire-btn arafaire-btn-primary w-100 py-2">
                                    <i class="fab fa-whatsapp me-2"></i>
                                    Enquire About This Job
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    data: {
        type: Array,
        default: () => []
    }
});

const search = ref('');

const filteredJobs = computed(() => {
    if (!search.value) return props.data;
    const q = search.value.toLowerCase();
    return props.data.filter(j =>
        (j.posisi && j.posisi.toLowerCase().includes(q)) ||
        (j.deskripsi && j.deskripsi.toLowerCase().includes(q)) ||
        (j.skill && j.skill.toLowerCase().includes(q))
    );
});
const formatDate = (val) => {
    if (!val) return '';
    return new Date(val).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
};
</script>
