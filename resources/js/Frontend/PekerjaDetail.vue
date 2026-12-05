<template>
    <base-layout>
        <Head :title="`Biodata ${pekerja.nama} - ${pekerja.kode_pekerja}`" />

        <div class="bg-light py-3 border-bottom">
            <div class="container">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><Link :href="route('home')">Home</Link></li>
                        <li class="breadcrumb-item"><Link :href="route('lowongan')">Kategori Job</Link></li>
                        <li class="breadcrumb-item" v-if="pekerja.lowongan">
                            <Link :href="route('lowongan.detail', pekerja.lowongan.id)">{{ pekerja.lowongan.posisi }}</Link>
                        </li>
                        <li class="breadcrumb-item active">{{ pekerja.nama }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="content py-4">
            <div class="container">
                <div class="row">
                    <!-- Left: Preview Biodata Card in Arafaire Green & Cream Style -->
                    <div class="col-12 col-lg-8 mb-4">
                        <div class="rounded shadow-lg p-3 p-md-4 text-white" style="background-color: #24413E;">
                            <!-- Header -->
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 border-bottom border-light pb-3 mb-3">
                                <div>
                                    <h3 class="fw-bold text-white mb-0" style="letter-spacing: 3px;">ARAFAIRE</h3>
                                    <small class="text-white-50">EMPLOYMENT AGENCY — BIODATA CALON PEKERJA</small>
                                </div>
                                <div class="text-start text-sm-end">
                                    <div class="fw-bold fs-5 text-uppercase text-decoration-underline">
                                        BIODATA: {{ pekerja.lowongan?.posisi || 'PEKERJA' }}
                                    </div>
                                    <span class="badge bg-danger">{{ pekerja.kode_pekerja }}</span>
                                </div>
                            </div>

                            <!-- Personal Info + Photo -->
                            <div class="row g-3 mb-3">
                                <div class="col-12 col-md-8">
                                    <div class="p-2 text-center fw-bold fs-5 text-uppercase border border-white" style="background-color: #1D7364;">
                                        {{ pekerja.nama }}
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-0 text-dark small" style="background-color: #FAFAF8; border-color: #A8D5B5;">
                                        <tbody>
                                            <tr>
                                                <td><strong>AGE / UMUR:</strong> {{ pekerja.umur_hitung }} Years Old</td>
                                                <td><strong>D.O.B:</strong> {{ pekerja.tanggal_lahir_formatted }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>BIRTH PLACE:</strong> {{ pekerja.tempat_lahir }}</td>
                                                <td><strong>MARITAL STATUS:</strong> {{ pekerja.status_perkawinan }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>NATIONALITY:</strong> {{ pekerja.warganegara || 'Indonesia' }}</td>
                                                <td><strong>HEIGHT & WEIGHT:</strong> {{ pekerja.tinggi_badan || '-' }} cm & {{ pekerja.berat_badan || '-' }} kg</td>
                                            </tr>
                                            <tr>
                                                <td><strong>RACE / SUKU:</strong> {{ pekerja.suku || '-' }}</td>
                                                <td><strong>RELIGION / AGAMA:</strong> {{ pekerja.agama || '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>LAST EDUCATION:</strong> {{ pekerja.pendidikan_terakhir || '-' }}</td>
                                                <td><strong>MEDICAL:</strong> <span class="badge bg-success" v-if="pekerja.medical_check">&#10003; FIT</span><span v-else>-</span></td>
                                            </tr>
                                            <tr>
                                                <td><strong>LAST JOB:</strong> {{ pekerja.kerja_terakhir || '-' }}</td>
                                                <td><strong>COMPLEXION:</strong> {{ pekerja.warna_kulit || 'Tanned' }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="2"><strong>ADDRESS / DOMISILI:</strong> {{ pekerja.alamat }}</td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-12 col-md-4">
                                    <div class="p-1 text-center fw-bold small text-uppercase border border-white" style="background-color: #1D7364;">
                                        PHOTOGRAPH / GAMBAR
                                    </div>
                                    <div class="border border-white bg-white text-center">
                                        <img :src="pekerja.foto || '/images/placeholder.png'" class="w-100" style="height: 245px; object-fit: cover;" :alt="pekerja.nama" />
                                    </div>
                                </div>
                            </div>

                            <!-- Language & Work Preference -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="p-2 fw-bold small text-uppercase border border-white" style="background-color: #1D7364;">
                                        WORK PREFERENCE / BIDANG KERJA:
                                    </div>
                                    <div class="p-3 text-dark border border-white" style="background-color: #E3F2E8; min-height: 110px;">
                                        <div v-if="pekerja.work_preferences && pekerja.work_preferences.length > 0">
                                            <div v-for="(pref, i) in pekerja.work_preferences" :key="i" class="fw-bold mb-1">
                                                &#10003; {{ pref }}
                                            </div>
                                        </div>
                                        <div v-else class="fw-bold">&#10003; {{ pekerja.lowongan?.posisi }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 fw-bold small text-uppercase border border-white" style="background-color: #2E8B7A;">
                                        LANGUAGE PROFICIENCY (KECEKAPAN BAHASA)
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-0 text-dark small" style="background-color: #FAFAF8;">
                                        <thead>
                                            <tr class="text-center">
                                                <th class="text-start">Bahasa</th>
                                                <th>Written (Tulis)</th>
                                                <th>Spoken (Cakap)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr class="text-center">
                                                <td class="text-start fw-bold">Indonesian</td>
                                                <td>{{ pekerja.bahasa_indonesia_tulis || 'GOOD' }}</td>
                                                <td>{{ pekerja.bahasa_indonesia_cakap || 'GOOD' }}</td>
                                            </tr>
                                            <tr class="text-center">
                                                <td class="text-start fw-bold">English</td>
                                                <td>{{ pekerja.bahasa_inggris_tulis || '-' }}</td>
                                                <td>{{ pekerja.bahasa_inggris_cakap || '-' }}</td>
                                            </tr>
                                            <tr class="text-center">
                                                <td class="text-start fw-bold">Mandarin</td>
                                                <td>{{ pekerja.bahasa_mandarin_tulis || '-' }}</td>
                                                <td>{{ pekerja.bahasa_mandarin_cakap || '-' }}</td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Form Sederhana Majikan (Direct ke WhatsApp Admin) -->
                    <div class="col-12 col-lg-4">
                        <div class="card shadow border-0 sticky-top" style="top: 90px;">
                            <div class="card-header text-white py-3" style="background-color: #1D7364;">
                                <h5 class="mb-0 text-white fw-bold">
                                    <i class="fa fa-check-circle me-2"></i> Pilih Calon Pekerja Ini
                                </h5>
                                <small class="text-white-50">Isi form singkat di bawah ini untuk langsung terhubung ke WhatsApp Admin</small>
                            </div>
                            <div class="card-body p-4">
                                <el-form label-position="top" @submit.prevent="submitOrder">
                                    <el-form-item label="Nama Lengkap Majikan / Pemesan" required>
                                        <el-input v-model="form.nama_majikan" placeholder="Contoh: Ibu Rina / Bpk. Budi" size="large" />
                                    </el-form-item>

                                    <el-form-item label="Nomor WhatsApp / HP Aktif" required>
                                        <el-input v-model="form.no_wa_majikan" placeholder="Contoh: 08123456789" size="large" />
                                    </el-form-item>

                                    <el-form-item label="Alamat Lengkap / Kota Domisili" required>
                                        <el-input v-model="form.alamat_majikan" type="textarea" :rows="3" placeholder="Masukkan alamat lengkap atau kota tempat tinggal Anda" />
                                    </el-form-item>

                                    <el-form-item label="Catatan Tambahan (Opsional)">
                                        <el-input v-model="form.catatan" type="textarea" :rows="2" placeholder="Kebutuhan khusus atau pertanyaan..." />
                                    </el-form-item>

                                    <button type="submit" class="btn btn-success w-100 py-3 fw-bold fs-6 shadow-sm" :disabled="loading">
                                        <i class="fab fa-whatsapp fa-lg me-2"></i>
                                        {{ loading ? 'Memproses...' : 'Submit & Hubungi WA Admin' }}
                                    </button>
                                </el-form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const props = defineProps({
    pekerja: {
        type: Object,
        required: true
    },
    pekerjaLain: {
        type: Array,
        default: () => []
    }
});

const loading = ref(false);
const form = ref({
    pekerja_id: props.pekerja.id,
    nama_majikan: '',
    no_wa_majikan: '',
    alamat_majikan: '',
    catatan: '',
});

const submitOrder = async () => {
    if (!form.value.nama_majikan || !form.value.no_wa_majikan || !form.value.alamat_majikan) {
        ElMessage.warning('Mohon lengkapi Nama, Nomor WhatsApp, dan Alamat Anda!');
        return;
    }

    loading.value = true;
    try {
        const res = await axios.post(route('pemesanan.store'), form.value);
        if (res.data.success && res.data.wa_url) {
            ElMessage.success('Berhasil! Mengarahkan ke WhatsApp Admin...');
            window.location.href = res.data.wa_url;
        }
    } catch (e) {
        ElMessage.error('Gagal mengirim permintaan. Pastikan seluruh kolom wajib sudah terisi.');
    } finally {
        loading.value = false;
    }
};
</script>

