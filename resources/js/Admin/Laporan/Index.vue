<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Incoming &amp; Placed Workers Report</h2>
                    <small class="text-muted">Daily, Monthly, and Yearly Filters — Export directly to Excel &amp; PDF</small>
                </div>
                <div class="d-flex gap-2 mt-2 mt-md-0">
                    <el-button type="success" size="large" @click="downloadExcel">
                        <i class="fa fa-file-excel me-2"></i> Export Excel Report
                    </el-button>
                    <el-button type="danger" size="large" @click="downloadPdf">
                        <i class="fa fa-file-pdf me-2"></i> Export PDF Report
                    </el-button>
                </div>
            </div>

            <!-- Summary Cards -->
            <el-row :gutter="16" class="mb-3">
                <el-col :md="6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-dark">
                        <div class="text-muted small">Active Period</div>
                        <div class="fw-bold fs-6 mt-1">{{ summary.periode_label || '-' }}</div>
                    </div>
                </el-col>
                <el-col :md="6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-primary">
                        <div class="text-muted small">Total Recorded Workers</div>
                        <div class="fw-bold fs-4 text-primary">{{ summary.total_data || 0 }}</div>
                    </div>
                </el-col>
                <el-col :md="6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-info">
                        <div class="text-muted small">Still Available</div>
                        <div class="fw-bold fs-4 text-info">{{ summary.total_tersedia || 0 }}</div>
                    </div>
                </el-col>
                <el-col :md="6">
                    <div class="p-3 bg-white rounded shadow-sm border-start border-4 border-success">
                        <div class="text-muted small">Placed Workers</div>
                        <div class="fw-bold fs-4 text-success">{{ summary.total_diterima || 0 }}</div>
                    </div>
                </el-col>
            </el-row>

            <!-- Daily / Monthly / Yearly Filter Panel -->
            <div class="block rounded bordered mb-4">
                <div class="block-content p-3">
                    <el-row :gutter="14" align="bottom">
                        <el-col :md="5">
                            <label class="form-label small fw-bold">Report Type</label>
                            <el-select v-model="filters.jenis" class="w-100" @change="fetchData(1)">
                                <el-option label="All (Incoming & Placed)" value="semua" />
                                <el-option label="Incoming Workers Only" value="masuk" />
                                <el-option label="Placed Workers Only" value="diterima" />
                            </el-select>
                        </el-col>

                        <el-col :md="4">
                            <label class="form-label small fw-bold">Period Filter</label>
                            <el-select v-model="filters.periode" class="w-100" @change="fetchData(1)">
                                <el-option label="Daily (By Date)" value="harian" />
                                <el-option label="Monthly (By Month)" value="bulanan" />
                                <el-option label="Yearly (By Year)" value="tahunan" />
                                <el-option label="All Time" value="semua" />
                            </el-select>
                        </el-col>

                        <!-- Date Input -->
                        <el-col :md="5" v-if="filters.periode === 'harian'">
                            <label class="form-label small fw-bold">Select Date</label>
                            <el-input type="date" v-model="filters.tanggal" @change="fetchData(1)" />
                        </el-col>

                        <!-- Month Input -->
                        <el-col :md="4" v-if="filters.periode === 'bulanan'">
                            <label class="form-label small fw-bold">Select Month</label>
                            <el-select v-model="filters.bulan" class="w-100" @change="fetchData(1)">
                                <el-option v-for="b in bulanOptions" :key="b.value" :label="b.label" :value="b.value" />
                            </el-select>
                        </el-col>

                        <!-- Year Input -->
                        <el-col :md="3" v-if="filters.periode === 'bulanan' || filters.periode === 'tahunan'">
                            <label class="form-label small fw-bold">Select Year</label>
                            <el-select v-model="filters.tahun" class="w-100" @change="fetchData(1)">
                                <el-option v-for="y in tahunOptions" :key="y" :label="String(y)" :value="y" />
                            </el-select>
                        </el-col>

                        <!-- Job Category Filter -->
                        <el-col :md="5">
                            <label class="form-label small fw-bold">Job Category</label>
                            <el-select v-model="filters.lowongan_id" placeholder="All Jobs" clearable class="w-100" @change="fetchData(1)">
                                <el-option v-for="job in lowonganList" :key="job.id" :label="job.posisi" :value="job.id" />
                            </el-select>
                        </el-col>
                    </el-row>
                </div>
            </div>

            <!-- Tabel Data Laporan -->
            <div class="block rounded bordered" v-loading="loading">
                <div class="block-content p-0">
                    <el-table :data="tableData" class="w-100" header-cell-class-name="bg-body text-dark">
                        <el-table-column type="index" width="50" />
                        <el-table-column prop="kode_pekerja" label="Kode" width="100" />
                        <el-table-column prop="nama" label="Nama Pekerja" min-width="170" />
                        <el-table-column label="Job" width="150">
                            <template #default="scope">
                                {{ scope.row.lowongan?.posisi || '-' }}
                            </template>
                        </el-table-column>
                        <el-table-column label="Umur / Asal" width="150">
                            <template #default="scope">
                                {{ scope.row.umur_hitung }} Thn — {{ scope.row.tempat_lahir }}
                            </template>
                        </el-table-column>
                        <el-table-column prop="tanggal_masuk" label="Tanggal Masuk" width="130" align="center" />
                        <el-table-column label="Status" width="140" align="center">
                            <template #default="scope">
                                <el-tag :type="scope.row.status === 'diterima' ? 'success' : 'primary'">
                                    {{ scope.row.status_label }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column prop="tanggal_diterima" label="Tanggal Diterima" width="140" align="center">
                            <template #default="scope">
                                {{ scope.row.tanggal_diterima || '-' }}
                            </template>
                        </el-table-column>
                        <el-table-column prop="nama_majikan" label="Nama Majikan" min-width="150">
                            <template #default="scope">
                                {{ scope.row.nama_majikan || '-' }}
                            </template>
                        </el-table-column>
                        <el-table-column label="Biodata PDF" width="120" align="center">
                            <template #default="scope">
                                <a :href="route('admin.pekerja.pdf', scope.row.id)" target="_blank" class="btn btn-sm btn-danger">
                                    <i class="fa fa-file-pdf"></i> PDF
                                </a>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>

                <div class="block-content py-2">
                    <el-row justify="space-between" align="middle">
                        <el-col :lg="12">
                            <p class="my-auto text-xs">Total: {{ total }} data</p>
                        </el-col>
                        <el-col :lg="12" class="text-end">
                            <el-pagination class="float-end" background layout="prev, pager, next" :page-size="25" :total="total" :current-page="page" @current-change="fetchData" />
                        </el-col>
                    </el-row>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

defineProps({
    lowonganList: {
        type: Array,
        default: () => []
    }
});

const now = new Date();
const filters = ref({
    jenis: 'semua',
    periode: 'bulanan',
    tanggal: now.toISOString().substr(0, 10),
    bulan: now.getMonth() + 1,
    tahun: now.getFullYear(),
    lowongan_id: '',
});

const bulanOptions = [
    { value: 1, label: 'Januari' },
    { value: 2, label: 'Februari' },
    { value: 3, label: 'Maret' },
    { value: 4, label: 'April' },
    { value: 5, label: 'Mei' },
    { value: 6, label: 'Juni' },
    { value: 7, label: 'Juli' },
    { value: 8, label: 'Agustus' },
    { value: 9, label: 'September' },
    { value: 10, label: 'Oktober' },
    { value: 11, label: 'November' },
    { value: 12, label: 'Desember' },
];

const currentYear = now.getFullYear();
const tahunOptions = [];
for (let y = currentYear + 1; y >= 2022; y--) {
    tahunOptions.push(y);
}

const loading = ref(false);
const summary = ref({});
const tableData = ref([]);
const total = ref(0);
const page = ref(1);

const fetchData = async (pg = 1) => {
    page.value = pg;
    loading.value = true;
    try {
        const res = await axios.get(route('admin.laporan.data'), {
            params: {
                ...filters.value,
                page: pg,
                limit: 25,
            }
        });
        summary.value = res.data.summary;
        tableData.value = res.data.table.data;
        total.value = res.data.table.total;
    } finally {
        loading.value = false;
    }
};

const buildQueryParams = () => {
    const params = new URLSearchParams();
    Object.entries(filters.value).forEach(([k, v]) => {
        if (v !== null && v !== '') {
            params.append(k, v);
        }
    });
    return params.toString();
};

const downloadExcel = () => {
    window.location.href = route('admin.laporan.export-excel') + '?' + buildQueryParams();
};

const downloadPdf = () => {
    window.location.href = route('admin.laporan.export-pdf') + '?' + buildQueryParams();
};

onMounted(() => {
    fetchData(1);
});
</script>

