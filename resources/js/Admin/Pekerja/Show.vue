<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="h4 mb-0 fw-bold">Detail Biodata: {{ data.nama }} ({{ data.kode_pekerja }})</h3>
                    <small class="text-muted">Job: {{ data.lowongan?.posisi || '-' }} | Status: {{ data.status_label }}</small>
                </div>
                <div class="d-flex gap-2">
                    <Link :href="route('admin.pekerja.index')" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Kembali
                    </Link>
                    <Link :href="route('admin.pekerja.edit', data.id)" class="btn btn-warning text-white">
                        <i class="fa fa-edit me-1"></i> Edit Biodata
                    </Link>
                    <a :href="route('admin.pekerja.pdf', data.id)" target="_blank" class="btn btn-danger">
                        <i class="fa fa-file-pdf me-1"></i> Buka / Cetak PDF
                    </a>
                    <a :href="route('admin.pekerja.pdf', { id: data.id, download: 1 })" class="btn btn-dark">
                        <i class="fa fa-download me-1"></i> Download PDF
                    </a>
                </div>
            </div>

            <!-- Dokumen Internal Admin (SIM & Passport - Tidak Tampil di PDF) -->
            <div class="block rounded bordered mb-4">
                <div class="block-header py-2 px-4 d-flex justify-content-between align-items-center" style="background-color: #114455;">
                    <h5 class="block-title text-white mb-0">
                        <i class="fa fa-folder-open me-2"></i> DOKUMEN INTERNAL ADMIN (SIM &amp; PASSPORT)
                    </h5>
                    <span class="badge bg-light text-dark">Hanya tersimpan di Web Admin (Tidak tampil di PDF)</span>
                </div>
                <div class="block-content p-4">
                    <el-row :gutter="24">
                        <el-col :md="12" class="mb-3 mb-md-0">
                            <div class="p-3 border rounded bg-light h-100">
                                <div class="fw-bold text-dark mb-2">
                                    <i class="fa fa-id-card me-1 text-primary"></i> Surat Izin Mengemudi (SIM)
                                </div>
                                <div class="mb-3">
                                    <span class="small text-muted me-2">Jenis SIM:</span>
                                    <template v-if="data.sim && data.sim.length > 0">
                                        <span v-for="(item, idx) in data.sim" :key="idx" class="badge bg-primary me-1">{{ item }}</span>
                                    </template>
                                    <span v-else class="text-muted small">- Belum ada data SIM -</span>
                                </div>
                                <div v-if="data.foto_sim_url || data.foto_sim">
                                    <img :src="data.foto_sim_url || data.foto_sim" alt="Foto SIM" class="img-fluid rounded border mb-2" style="max-height: 220px; object-fit: contain; background: #fff;" />
                                    <div class="d-flex gap-2">
                                        <a :href="data.foto_sim_url || data.foto_sim" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-external-link-alt me-1"></i> Lihat Penuh
                                        </a>
                                        <a :href="data.foto_sim_url ? `${data.foto_sim_url}?download=1` : data.foto_sim" download class="btn btn-sm btn-primary">
                                            <i class="fa fa-download me-1"></i> Unduh Foto SIM
                                        </a>
                                    </div>
                                </div>
                                <div v-else class="text-muted small fst-italic">
                                    Foto SIM belum diunggah.
                                </div>
                            </div>
                        </el-col>
                        <el-col :md="12">
                            <div class="p-3 border rounded bg-light h-100">
                                <div class="fw-bold text-dark mb-2">
                                    <i class="fa fa-passport me-1 text-danger"></i> Foto Passport
                                </div>
                                <div class="mb-3 small text-muted">
                                    No. Paspor: <strong class="text-dark">{{ data.no_paspor || '-' }}</strong>
                                </div>
                                <div v-if="data.foto_passport_url || data.foto_passport">
                                    <img :src="data.foto_passport_url || data.foto_passport" alt="Foto Passport" class="img-fluid rounded border mb-2" style="max-height: 220px; object-fit: contain; background: #fff;" />
                                    <div class="d-flex gap-2">
                                        <a :href="data.foto_passport_url || data.foto_passport" target="_blank" class="btn btn-sm btn-outline-danger">
                                            <i class="fa fa-external-link-alt me-1"></i> Lihat Penuh
                                        </a>
                                        <a :href="data.foto_passport_url ? `${data.foto_passport_url}?download=1` : data.foto_passport" download class="btn btn-sm btn-danger">
                                            <i class="fa fa-download me-1"></i> Unduh Foto Passport
                                        </a>
                                    </div>
                                </div>
                                <div v-else class="text-muted small fst-italic">
                                    Foto Passport belum diunggah.
                                </div>
                            </div>
                        </el-col>
                    </el-row>
                </div>
            </div>

            <!-- Live Embedded PDF Preview -->
            <div class="block rounded bordered mb-4">
                <div class="block-header bg-dark text-white py-2 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="block-title text-white mb-0">
                        <i class="fa fa-file-pdf me-2"></i> PREVIEW BIODATA PDF ARAFAIRE
                    </h5>
                    <span class="badge bg-success">{{ data.status_label }}</span>
                </div>
                <div class="block-content p-0">
                    <iframe :src="route('admin.pekerja.pdf', data.id)" width="100%" height="780px" style="border: none;"></iframe>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    data: {
        type: Object,
        required: true
    }
});

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('auto_pdf') === '1') {
        window.open(route('admin.pekerja.pdf', props.data.id), '_blank');
    }
});
</script>

