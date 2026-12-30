<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Manage Worker Biodata</h2>
                    <small class="text-muted">Input biodata by Admin, displayed in Client Portal &amp; exported directly to PDF CV</small>
                </div>
                <div class="d-flex gap-2">
                    <el-button type="primary" :tag="Link" :href="route('admin.pekerja.create')">
                        <i class="fa fa-plus me-1"></i>
                        Add Worker Biodata
                    </el-button>
                </div>
            </div>

            <div class="block rounded bordered" v-loading="isLoading">
                <div class="block-content py-3">
                    <el-row :gutter="12">
                        <el-col :md="4">
                            <el-select v-model="limit" placeholder="Per page" class="w-100" @change="fetchData(1)">
                                <el-option label="25 Rows" :value="25" />
                                <el-option label="50 Rows" :value="50" />
                                <el-option label="100 Rows" :value="100" />
                            </el-select>
                        </el-col>
                        <el-col :md="5">
                            <el-select v-model="lowonganFilter" placeholder="Filter Job Category" class="w-100" clearable @change="fetchData(1)">
                                <el-option v-for="job in lowonganList" :key="job.id" :label="job.posisi" :value="job.id" />
                            </el-select>
                        </el-col>
                        <el-col :md="5">
                            <el-select v-model="statusFilter" placeholder="Filter Status" class="w-100" clearable @change="fetchData(1)">
                                <el-option label="All Statuses" value="all" />
                                <el-option label="Available (In Portal)" value="tersedia" />
                                <el-option label="In Process / Reserved" value="dipesan" />
                                <el-option label="Placed / Hired" value="diterima" />
                                <el-option label="Inactive" value="nonaktif" />
                            </el-select>
                        </el-col>
                        <el-col :md="7">
                            <el-input v-model="searchKeyword" placeholder="Search name, biodata code, origin..." clearable @input="doSearch">
                                <template #prefix><i class="fa fa-search"></i></template>
                            </el-input>
                        </el-col>
                        <el-col :md="3">
                            <el-button class="w-100" @click="resetFilters">
                                <i class="fa fa-refresh me-1"></i> Reset
                            </el-button>
                        </el-col>
                    </el-row>
                </div>

                <div class="block-content p-0">
                    <el-table :data="data" class="w-100" header-cell-class-name="bg-body text-dark">
                        <el-table-column type="index" width="42" align="center" />
                        <el-table-column label="Photo" width="68" align="center">
                            <template #default="scope">
                                <img :src="scope.row.foto || '/images/placeholder.png'" style="width: 44px; height: 52px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;" />
                            </template>
                        </el-table-column>
                        <el-table-column label="Name & Code" min-width="140">
                            <template #default="scope">
                                <div class="fw-bold text-dark">{{ scope.row.nama }}</div>
                                <span class="badge bg-dark">{{ scope.row.kode_pekerja }}</span>
                            </template>
                        </el-table-column>
                        <el-table-column label="Job Category" min-width="135">
                            <template #default="scope">
                                <el-tag type="danger" effect="plain" class="fw-semibold text-wrap h-auto py-1">
                                    {{ scope.row.lowongan?.posisi || '-' }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="Age / Origin" width="120">
                            <template #default="scope">
                                <div>{{ scope.row.umur_hitung }} yrs ({{ scope.row.status_perkawinan }})</div>
                                <small class="text-muted">{{ scope.row.tempat_lahir }}</small>
                            </template>
                        </el-table-column>
                        <el-table-column label="Joined & Placed" width="130">
                            <template #default="scope">
                                <div class="small"><strong>Joined:</strong> {{ scope.row.tanggal_masuk || '-' }}</div>
                                <div class="small text-success" v-if="scope.row.tanggal_diterima">
                                    <strong>Placed:</strong> {{ scope.row.tanggal_diterima }}
                                </div>
                            </template>
                        </el-table-column>
                        <el-table-column label="Status" width="105" align="center">
                            <template #default="scope">
                                <el-tag :type="scope.row.status === 'tersedia' ? 'primary' : (scope.row.status === 'diterima' ? 'success' : 'warning')" size="small">
                                    {{ scope.row.status_label }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="Actions & Biodata" width="235" align="center" fixed="right">
                            <template #default="scope">
                                <div class="d-flex flex-column gap-1 align-items-center">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        <Link :href="route('admin.pekerja.edit', scope.row.id)" class="btn btn-sm btn-warning text-white fw-semibold" title="Edit Worker Data">
                                            <i class="fa fa-edit me-1"></i> Edit Data
                                        </Link>
                                        <a :href="route('admin.pekerja.pdf', { id: scope.row.id, download: 1 })" class="btn btn-sm btn-danger fw-semibold" title="Download Biodata PDF">
                                            <i class="fa fa-download me-1"></i> Download PDF
                                        </a>
                                    </div>
                                    <div class="d-flex justify-content-center gap-1">
                                        <Link :href="route('admin.pekerja.show', scope.row.id)" class="btn btn-sm btn-info text-white" title="Preview Biodata PDF">
                                            <i class="fa fa-eye me-1"></i> Details
                                        </Link>
                                        <button
                                            v-if="['owner', 'admin_brunei'].includes($page.props.user?.level)"
                                            type="button"
                                            class="btn btn-sm btn-success"
                                            @click="openStatusModal(scope.row)"
                                            title="Change Status (Available / Placed)"
                                        >
                                            <i class="fa fa-check"></i>
                                        </button>
                                        <button
                                            v-if="['owner', 'admin_brunei'].includes($page.props.user?.level) || scope.row.status !== 'diterima'"
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            @click="hapus(scope.row.id)"
                                            title="Delete Biodata"
                                        >
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>

                <div class="block-content py-2">
                    <el-row justify="space-between" align="middle">
                        <el-col :lg="12">
                            <p class="my-auto text-xs">Menampilkan {{ from }} sampai {{ to }} dari {{ total }} pekerja</p>
                        </el-col>
                        <el-col :lg="12" class="text-end">
                            <el-pagination class="float-end" background layout="prev, pager, next" :page-size="pageSize" :total="total" :current-page="page" @current-change="fetchData" />
                        </el-col>
                    </el-row>
                </div>
            </div>

            <!-- Quick Status Update Modal -->
            <el-dialog v-model="showStatusDialog" title="Update Candidate Status" width="460px">
                <el-form label-position="top" v-if="selectedRow">
                    <div class="mb-3 p-2 bg-light rounded">
                        <strong>{{ selectedRow.nama }}</strong> ({{ selectedRow.kode_pekerja }}) — {{ selectedRow.lowongan?.posisi }}
                    </div>
                    <el-form-item label="Worker Status">
                        <el-select v-model="statusForm.status" class="w-100">
                            <el-option label="Available (Shown in Client Portal)" value="tersedia" />
                            <el-option label="In Process / Reserved" value="dipesan" />
                            <el-option label="Placed / Hired" value="diterima" />
                            <el-option label="Inactive" value="nonaktif" />
                        </el-select>
                    </el-form-item>
                    <el-form-item label="Placed Date" v-if="statusForm.status === 'diterima'">
                        <el-input type="date" v-model="statusForm.tanggal_diterima" />
                    </el-form-item>
                    <el-form-item label="Employer Name (Optional)" v-if="statusForm.status === 'diterima'">
                        <el-input v-model="statusForm.nama_majikan" placeholder="Enter employer name..." />
                    </el-form-item>
                    <div class="text-end mt-3">
                        <el-button @click="showStatusDialog = false">Cancel</el-button>
                        <el-button type="primary" @click="saveStatus">Save Status</el-button>
                    </div>
                </el-form>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage, ElMessageBox } from 'element-plus';

defineProps({
    lowonganList: {
        type: Array,
        default: () => []
    }
});

const data = ref([]);
const isLoading = ref(true);
const searchKeyword = ref('');
const lowonganFilter = ref('');
const statusFilter = ref('all');
const limit = ref(25);
const total = ref(0);
const from = ref(0);
const to = ref(0);
const page = ref(1);
const pageSize = ref(25);

const showStatusDialog = ref(false);
const selectedRow = ref(null);
const statusForm = ref({
    status: 'tersedia',
    tanggal_diterima: new Date().toISOString().substr(0, 10),
    nama_majikan: '',
});

const fetchData = async (pg = 1) => {
    page.value = pg;
    isLoading.value = true;
    try {
        const res = await axios.get(route('admin.pekerja.data'), {
            params: {
                page: pg,
                limit: limit.value,
                q: searchKeyword.value,
                lowongan_id: lowonganFilter.value,
                status: statusFilter.value,
            }
        });
        data.value = res.data.data;
        total.value = res.data.total;
        from.value = res.data.from || 0;
        to.value = res.data.to || 0;
        pageSize.value = res.data.per_page;
    } finally {
        isLoading.value = false;
    }
};

let searchTimer = null;
const doSearch = () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchData(1), 350);
};

const resetFilters = () => {
    searchKeyword.value = '';
    lowonganFilter.value = '';
    statusFilter.value = 'all';
    fetchData(1);
};

const openStatusModal = (row) => {
    selectedRow.value = row;
    statusForm.value.status = row.status;
    statusForm.value.tanggal_diterima = row.tanggal_diterima || new Date().toISOString().substr(0, 10);
    statusForm.value.nama_majikan = row.nama_majikan || '';
    showStatusDialog.value = true;
};

const saveStatus = async () => {
    try {
        await axios.post(route('admin.pekerja.status', selectedRow.value.id), statusForm.value);
        ElMessage.success('Worker status updated successfully!');
        showStatusDialog.value = false;
        fetchData(page.value);
    } catch (e) {
        ElMessage.error('Failed to update status.');
    }
};

const hapus = async (id) => {
    try {
        await ElMessageBox.confirm('Are you sure you want to delete this worker biodata?', 'Confirmation', {
            type: 'warning',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
        });
    } catch {
        return;
    }

    try {
        await axios.post(route('admin.pekerja.delete', id), { _method: 'DELETE' });
        ElMessage.success('Data deleted successfully!');
        fetchData(page.value);
    } catch (err) {
        ElMessage.error(err?.response?.data?.message || 'Failed to delete worker biodata.');
    }
};

onMounted(() => {
    fetchData(1);
});
</script>

