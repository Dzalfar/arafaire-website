<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Employer Orders (WhatsApp Log)</h2>
                    <small class="text-muted">List of employers who submitted order forms from the web</small>
                </div>
            </div>

            <!-- Order Status Summary -->
            <el-row :gutter="12" class="mb-3">
                <el-col :xs="12" :sm="8" :md="4" class="mb-2">
                    <div class="block rounded bordered p-3 text-center cursor-pointer" :class="statusFilter === 'all' ? 'border-primary' : ''" @click="setFilter('all')" style="cursor: pointer;">
                        <div class="fs-4 fw-bold text-dark">{{ summary.total }}</div>
                        <small class="text-muted">Total Orders</small>
                    </div>
                </el-col>
                <el-col :xs="12" :sm="8" :md="5" class="mb-2">
                    <div class="block rounded bordered p-3 text-center" :class="statusFilter === 'pending' ? 'border-warning' : ''" @click="setFilter('pending')" style="cursor: pointer;">
                        <div class="fs-4 fw-bold text-warning">{{ summary.pending }}</div>
                        <small class="text-muted">New (WA)</small>
                    </div>
                </el-col>
                <el-col :xs="12" :sm="8" :md="5" class="mb-2">
                    <div class="block rounded bordered p-3 text-center" :class="statusFilter === 'dihubungi' ? 'border-primary' : ''" @click="setFilter('dihubungi')" style="cursor: pointer;">
                        <div class="fs-4 fw-bold text-primary">{{ summary.dihubungi }}</div>
                        <small class="text-muted">In Progress</small>
                    </div>
                </el-col>
                <el-col :xs="12" :sm="8" :md="5" class="mb-2">
                    <div class="block rounded bordered p-3 text-center" :class="statusFilter === 'diterima' ? 'border-success' : ''" @click="setFilter('diterima')" style="cursor: pointer;">
                        <div class="fs-4 fw-bold text-success">{{ summary.diterima }}</div>
                        <small class="text-muted">Deal / Placed</small>
                    </div>
                </el-col>
                <el-col :xs="12" :sm="8" :md="5" class="mb-2">
                    <div class="block rounded bordered p-3 text-center" :class="statusFilter === 'batal' ? 'border-danger' : ''" @click="setFilter('batal')" style="cursor: pointer;">
                        <div class="fs-4 fw-bold text-danger">{{ summary.batal }}</div>
                        <small class="text-muted">Cancelled</small>
                    </div>
                </el-col>
            </el-row>

            <div class="block rounded bordered" v-loading="loading">
                <div class="block-content py-3">
                    <el-row :gutter="14">
                        <el-col :md="8">
                            <el-input v-model="search" placeholder="Search employer name, WA number, or worker name..." clearable @input="fetchData(1)">
                                <template #prefix><i class="fa fa-search"></i></template>
                            </el-input>
                        </el-col>
                        <el-col :md="6">
                            <el-select v-model="statusFilter" class="w-100" @change="fetchData(1)">
                                <el-option label="All Statuses" value="all" />
                                <el-option label="New (WA)" value="pending" />
                                <el-option label="In Progress" value="dihubungi" />
                                <el-option label="Deal / Worker Placed" value="diterima" />
                                <el-option label="Cancelled" value="batal" />
                            </el-select>
                        </el-col>
                    </el-row>
                </div>

                <div class="block-content p-0">
                    <el-table :data="data" class="w-100" header-cell-class-name="bg-body text-dark">
                        <el-table-column type="index" width="50" />
                        <el-table-column label="Selected Candidate" min-width="210">
                            <template #default="scope">
                                <div class="fw-bold">{{ scope.row.pekerja?.nama || '-' }}</div>
                                <small class="text-muted d-block">{{ scope.row.pekerja?.kode_pekerja }} — {{ scope.row.lowongan?.posisi }}</small>
                                <el-tag v-if="scope.row.pekerja" size="small" class="mt-1" :type="workerStatusTag(scope.row.pekerja.status)">
                                    Status: {{ scope.row.pekerja.status_label }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column prop="nama_majikan" label="Employer Name" min-width="150" />
                        <el-table-column label="Employer WhatsApp" width="160">
                            <template #default="scope">
                                <a :href="'https://wa.me/' + formatWa(scope.row.no_wa_majikan)" target="_blank" class="text-success fw-bold text-decoration-none">
                                    <i class="fab fa-whatsapp me-1"></i> {{ scope.row.no_wa_majikan }}
                                </a>
                            </template>
                        </el-table-column>
                        <el-table-column prop="alamat_majikan" label="Employer Address" min-width="180" />
                        <el-table-column prop="catatan" label="Notes" min-width="140" />
                        <el-table-column label="Status" width="175" align="center">
                            <template #default="scope">
                                <el-tag :type="orderStatusTag(scope.row.status)">
                                    {{ scope.row.status_label }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="Actions" width="250" align="center">
                            <template #default="scope">
                                <div class="d-flex flex-wrap justify-content-center gap-1">
                                    <el-button
                                        v-if="scope.row.status === 'pending' && scope.row.pekerja?.status !== 'diterima'"
                                        size="small"
                                        type="primary"
                                        plain
                                        @click="updateOrderStatus(scope.row, 'dihubungi')"
                                    >
                                        Proses
                                    </el-button>
                                    <el-button
                                        v-if="scope.row.status !== 'diterima' && scope.row.status !== 'batal' && scope.row.pekerja?.status !== 'diterima'"
                                        size="small"
                                        type="success"
                                        @click="updateOrderStatus(scope.row, 'diterima')"
                                    >
                                        Terima Pekerja
                                    </el-button>
                                    <el-button
                                        v-if="scope.row.status === 'pending' || scope.row.status === 'dihubungi'"
                                        size="small"
                                        type="warning"
                                        plain
                                        @click="updateOrderStatus(scope.row, 'batal')"
                                    >
                                        Cancel
                                    </el-button>
                                    <el-tag
                                        v-if="scope.row.status !== 'diterima' && scope.row.pekerja?.status === 'diterima'"
                                        size="small"
                                        type="info"
                                    >
                                        Already Placed
                                    </el-tag>
                                    <el-button size="small" type="danger" plain @click="hapus(scope.row.id)">
                                        <i class="fa fa-trash"></i>
                                    </el-button>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                    <div class="d-flex justify-content-end p-3" v-if="total > perPage">
                        <el-pagination
                            background
                            layout="prev, pager, next"
                            :current-page="currentPage"
                            :page-size="perPage"
                            :total="total"
                            @current-change="fetchData"
                        />
                    </div>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import { ElMessage, ElMessageBox } from 'element-plus';

const data = ref([]);
const loading = ref(false);
const search = ref('');
const statusFilter = ref('all');
const currentPage = ref(1);
const perPage = ref(25);
const total = ref(0);
const summary = ref({
    total: 0,
    pending: 0,
    dihubungi: 0,
    diterima: 0,
    batal: 0,
});

const orderStatusTag = (status) => {
    if (status === 'diterima') return 'success';
    if (status === 'dihubungi') return 'primary';
    if (status === 'pending') return 'warning';
    if (status === 'batal') return 'danger';
    return 'info';
};

const workerStatusTag = (status) => {
    if (status === 'diterima') return 'success';
    if (status === 'dipesan') return 'warning';
    if (status === 'tersedia') return 'info';
    return 'danger';
};

const setFilter = (status) => {
    statusFilter.value = status;
    fetchData(1);
};

const formatWa = (no) => {
    if (!no) return '';
    let clean = no.replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) clean = '62' + clean.substring(1);
    return clean;
};

const fetchData = async (pg = 1) => {
    loading.value = true;
    currentPage.value = pg;
    try {
        const res = await axios.get(route('admin.pemesanan.data'), {
            params: {
                page: pg,
                q: search.value,
                status: statusFilter.value,
            }
        });
        data.value = res.data.data || [];
        total.value = res.data.total || 0;
        perPage.value = res.data.per_page || 25;
        if (res.data.summary) {
            summary.value = res.data.summary;
        }
    } finally {
        loading.value = false;
    }
};

const updateOrderStatus = async (row, status) => {
    try {
        const res = await axios.post(route('admin.pemesanan.status', row.id), {
            status,
            tanggal_diterima: new Date().toISOString().substr(0, 10)
        });
        ElMessage.success(res.data?.message || 'Status pesanan berhasil diperbarui!');
        fetchData(currentPage.value);
    } catch (e) {
        ElMessage.error(e.response?.data?.message || 'Gagal memperbarui status');
        fetchData(currentPage.value);
    }
};

const hapus = (id) => {
    ElMessageBox.confirm('Hapus riwayat pesanan majikan ini?', 'Konfirmasi', { type: 'warning' })
        .then(async () => {
            await axios.delete(route('admin.pemesanan.delete', id));
            ElMessage.success('Dihapus');
            fetchData(1);
        }).catch(() => {});
};

onMounted(() => {
    fetchData(1);
});
</script>

