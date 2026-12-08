<template>
    <base-layout>
        <Head :title="`Calon Pekerja ${job.posisi}`" />

        <!-- Header Banner -->
        <div class="py-4 mb-4 text-white" style="background: linear-gradient(135deg, #1D7364 0%, #24413E 100%);">
            <div class="container">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <Link :href="route('home')" class="text-white-50 text-decoration-none">Home</Link>
                        </li>
                        <li class="breadcrumb-item">
                            <Link :href="route('lowongan')" class="text-white-50 text-decoration-none">Kategori Job</Link>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">{{ job.posisi }}</li>
                    </ol>
                </nav>
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-white mb-1">Daftar Calon Pekerja: {{ job.posisi }}</h2>
                        <p class="mb-0 text-white-50">{{ job.deskripsi }}</p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <span class="badge bg-danger fs-6 px-3 py-2">
                            {{ filteredPekerja.length }} Calon Pekerja Tersedia
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="content pb-5">
            <div class="container">
                <!-- Filter Calon Pekerja -->
                <div class="block rounded shadow-sm mb-4">
                    <div class="block-content p-3">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <el-input v-model="search" placeholder="Cari nama pekerja, kode biodata, asal daerah, atau keahlian..." clearable size="large">
                                    <template #prefix>
                                        <i class="fa fa-search"></i>
                                    </template>
                                </el-input>
                            </div>
                            <div class="col-md-3">
                                <el-select v-model="filterMarital" placeholder="Status Perkawinan" clearable size="large" class="w-100">
                                    <el-option label="Single / Lajang" value="Single" />
                                    <el-option label="Married / Menikah" value="Married" />
                                    <el-option label="Divorced / Cerai" value="Divorced" />
                                    <el-option label="Widowed" value="Widowed" />
                                </el-select>
                            </div>
                            <div class="col-md-3">
                                <Link :href="route('lowongan')" class="btn btn-outline-secondary w-100 py-2">
                                    <i class="fa fa-arrow-left me-1"></i> Ganti Kategori Job
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grid Katalog Calon Pekerja -->
                <div v-if="filteredPekerja.length === 0" class="text-center py-5 bg-white rounded shadow-sm">
                    <i class="fa fa-user-clock fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Belum ada calon pekerja tersedia untuk filter ini</h4>
                    <p class="text-muted">Silakan cek kategori Job lainnya atau hubungi Admin kami.</p>
                </div>

                <div v-else class="row">
                    <div v-for="worker in filteredPekerja" :key="worker.id" class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow border-0 overflow-hidden worker-card">
                            <!-- Card Top Header -->
                            <div class="px-3 py-2 text-white d-flex justify-content-between align-items-center" style="background-color: #1D7364;">
                                <span class="fw-bold text-uppercase">{{ worker.nama }}</span>
                                <span class="badge bg-light text-dark">{{ worker.kode_pekerja }}</span>
                            </div>

                            <div class="row g-0">
                                <!-- Foto Calon Pekerja -->
                                <div class="col-12 col-sm-5 bg-light">
                                    <img :src="worker.foto || '/images/placeholder.png'" class="w-100 h-100" style="object-fit: cover; min-height: 210px; max-height: 240px;" :alt="worker.nama" />
                                </div>
                                <!-- Ringkasan Biodata -->
                                <div class="col-12 col-sm-7" style="background-color: #E3F2E8;">
                                    <div class="p-3 small text-dark">
                                        <div class="mb-1"><strong>JOB:</strong> <span class="text-danger fw-bold">{{ job.posisi }}</span></div>
                                        <div class="mb-1"><strong>AGE / UMUR:</strong> {{ worker.umur_hitung }} Years Old</div>
                                        <div class="mb-1"><strong>ASAL:</strong> {{ worker.tempat_lahir }}</div>
                                        <div class="mb-1"><strong>STATUS:</strong> {{ worker.status_perkawinan }}</div>
                                        <div class="mb-1"><strong>HT & WT:</strong> {{ worker.tinggi_badan || '-' }}cm / {{ worker.berat_badan || '-' }}kg</div>
                                        <div class="mb-1"><strong>EDUCATION:</strong> {{ worker.pendidikan_terakhir || '-' }}</div>
                                        <div class="mb-1"><strong>RELIGION:</strong> {{ worker.agama || '-' }}</div>
                                        <div class="mb-0">
                                            <strong>MEDICAL:</strong>
                                            <span class="badge bg-success ms-1" v-if="worker.medical_check">&#10003; FIT</span>
                                            <span class="badge bg-secondary ms-1" v-else>-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Work Preference & Actions -->
                            <div class="card-body d-flex flex-column justify-content-between pt-2 pb-3 px-3" style="background-color: #24413E; color: #fff;">
                                <div class="mb-3">
                                    <div class="small text-white-50 fw-semibold mb-1">WORK PREFERENCE:</div>
                                    <div v-if="worker.work_preferences && worker.work_preferences.length > 0" class="d-flex flex-wrap gap-1">
                                        <span v-for="(pref, idx) in worker.work_preferences" :key="idx" class="badge bg-light text-dark" style="font-size: 11px;">
                                            &#10003; {{ pref }}
                                        </span>
                                    </div>
                                    <span v-else class="small text-white-50">&#10003; {{ job.posisi }}</span>
                                </div>

                                <div class="d-flex flex-column flex-sm-row gap-2">
                                    <Link :href="route('pekerja.detail', worker.id)" class="btn btn-sm btn-light fw-bold flex-fill">
                                        <i class="fa fa-id-card me-1"></i> Detail Biodata
                                    </Link>
                                    <button type="button" class="btn btn-sm btn-danger fw-bold flex-fill" @click="openOrderModal(worker)">
                                        <i class="fab fa-whatsapp me-1"></i> Pilih Pekerja
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Form Sederhana Majikan -> Direct ke WhatsApp Admin -->
        <el-dialog v-model="showModal" title="Form Pemesanan Calon Pekerja" width="500px" destroy-on-close>
            <div v-if="selectedWorker" class="mb-3 p-3 rounded" style="background-color: #f0f5f7; border-left: 4px solid #114455;">
                <div class="d-flex align-items-center gap-3">
                    <img :src="selectedWorker.foto || '/images/placeholder.png'" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" />
                    <div>
                        <h6 class="fw-bold mb-0">{{ selectedWorker.nama }} ({{ selectedWorker.kode_pekerja }})</h6>
                        <div class="small text-muted">Job: <strong>{{ job.posisi }}</strong> | Umur: {{ selectedWorker.umur_hitung }} Thn | Asal: {{ selectedWorker.tempat_lahir }}</div>
                    </div>
                </div>
            </div>

            <el-form label-position="top" @submit.prevent="submitOrder">
                <el-form-item label="Nama Lengkap Anda (Majikan)" required>
                    <el-input v-model="orderForm.nama_majikan" placeholder="Masukkan nama lengkap Anda" size="large" />
                </el-form-item>
                <el-form-item label="Nomor WhatsApp / HP Aktif" required>
                    <el-input v-model="orderForm.no_wa_majikan" placeholder="Contoh: 081234567890" size="large" />
                </el-form-item>
                <el-form-item label="Alamat Lengkap / Kota Domisili" required>
                    <el-input v-model="orderForm.alamat_majikan" type="textarea" :rows="2" placeholder="Masukkan alamat atau kota domisili Anda" />
                </el-form-item>
                <el-form-item label="Catatan Tambahan (Opsional)">
                    <el-input v-model="orderForm.catatan" type="textarea" :rows="2" placeholder="Catatan tambahan untuk Admin..." />
                </el-form-item>

                <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2 mt-4">
                    <el-button @click="showModal = false">Batal</el-button>
                    <el-button type="success" native-type="submit" :loading="submitting" size="large">
                        <i class="fab fa-whatsapp fa-lg me-2"></i> Submit & Lanjut ke WhatsApp Admin
                    </el-button>
                </div>
            </el-form>
        </el-dialog>
    </base-layout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const props = defineProps({
    job: {
        type: Object,
        required: true
    },
    pekerja: {
        type: Array,
        default: () => []
    },
    relatedJobs: {
        type: Array,
        default: () => []
    }
});

const search = ref('');
const filterMarital = ref('');
const showModal = ref(false);
const selectedWorker = ref(null);
const submitting = ref(false);

const orderForm = ref({
    pekerja_id: null,
    nama_majikan: '',
    no_wa_majikan: '',
    alamat_majikan: '',
    catatan: '',
});

const filteredPekerja = computed(() => {
    return props.pekerja.filter(w => {
        const matchSearch = !search.value ||
            (w.nama && w.nama.toLowerCase().includes(search.value.toLowerCase())) ||
            (w.kode_pekerja && w.kode_pekerja.toLowerCase().includes(search.value.toLowerCase())) ||
            (w.tempat_lahir && w.tempat_lahir.toLowerCase().includes(search.value.toLowerCase()));
        const matchMarital = !filterMarital.value || w.status_perkawinan === filterMarital.value;
        return matchSearch && matchMarital;
    });
});

const openOrderModal = (worker) => {
    selectedWorker.value = worker;
    orderForm.value.pekerja_id = worker.id;
    showModal.value = true;
};

const submitOrder = async () => {
    if (!orderForm.value.nama_majikan || !orderForm.value.no_wa_majikan || !orderForm.value.alamat_majikan) {
        ElMessage.warning('Please fill in your Name, WhatsApp Number, and Address first!');
        return;
    }

    submitting.value = true;
    try {
        const res = await axios.post(route('pemesanan.store'), orderForm.value);
        if (res.data.success && res.data.wa_url) {
            ElMessage.success('Redirecting to Admin WhatsApp...');
            showModal.value = false;
            window.location.href = res.data.wa_url;
        }
    } catch (err) {
        ElMessage.error(err.response?.data?.message || 'An error occurred while submitting your request.');
    } finally {
        submitting.value = false;
    }
};
</script>

<style scoped>
.worker-card {
    transition: transform 0.2s ease;
}
.worker-card:hover {
    transform: translateY(-4px);
}
</style>
