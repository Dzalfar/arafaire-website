<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Manage Jobs / Job Categories</h2>
                    <small class="text-muted">Active jobs added here are displayed on the public website</small>
                </div>
                <div class="space-x-1">
                    <el-button type="primary" :tag="Link" :href="route('admin.lowongan.create')">
                        <i class="si si-plus me-1"></i>
                        Add New Job
                    </el-button>
                </div>
            </div>
            <div class="block rounded bordered" v-loading="isLoading">
                <div class="block-content py-3">
                    <el-row justify="space-between">
                        <el-col :span="12">
                            <el-select v-model="limit" placeholder="Select" style="width: 110px" @change="fetchData(1)">
                                <el-option label="25" value="25"/>
                                <el-option label="50" value="50"/>
                                <el-option label="100" value="100"/>
                            </el-select>
                        </el-col>
                        <el-col :span="7">
                            <el-input v-model="searchKeyword" @input="doSearch" placeholder="Search jobs (Domestic Helper, Waiter, etc.)..." clearable>
                                <template #prefix>
                                    <span><i class="fa fa-search"></i></span>
                                </template>
                            </el-input>
                        </el-col>
                    </el-row>
                </div>
                <div class="block-content p-0">
                    <el-table :data="data" class="w-100" @sort-change="sortChange" header-cell-class-name="bg-body text-dark">
                        <el-table-column type="index" width="50" />
                        <el-table-column prop="posisi" label="Job Title / Position" min-width="180" sortable show-overflow-tooltip/>
                        <el-table-column prop="skill" label="Skills / Field" min-width="180" show-overflow-tooltip/>
                        <el-table-column prop="lokasi" label="Location" width="160" sortable show-overflow-tooltip/>
                        <el-table-column label="Available Candidates" width="180" align="center">
                            <template #default="scope">
                                <el-tag type="primary" effect="dark">
                                    {{ scope.row.pekerja_tersedia_count || 0 }} Available (Total: {{ scope.row.pekerja_count || 0 }})
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column prop="status" label="Status" width="170" sortable align="center">
                            <template #default="scope">
                                <div class="d-flex align-items-center justify-content-center gap-2">
                                    <el-switch
                                        :model-value="scope.row.status === 'buka'"
                                        :loading="togglingId === scope.row.id"
                                        active-color="#198754"
                                        inactive-color="#dc3545"
                                        @change="(val) => toggleStatus(scope.row, val)"
                                    />
                                    <el-tag :type="scope.row.status === 'buka' ? 'success' : 'danger'" size="small">
                                        {{ scope.row.status === 'buka' ? 'Open' : 'Closed' }}
                                    </el-tag>
                                </div>
                            </template>
                        </el-table-column>
                        <el-table-column label="Actions" align="center" width="180">
                            <template #default="scope">
                                <div class="d-flex justify-content-center gap-1">
                                    <Link :href="route('admin.lowongan.edit', {id: scope.row.id})" class="btn btn-sm btn-warning text-white">
                                        <i class="fa fa-edit me-1"></i> Edit
                                    </Link>
                                    <button type="button" class="btn btn-sm btn-danger" @click.prevent="hapus(scope.row.id)">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>
                <div class="block-content py-2">
                    <el-row justify="space-between">
                        <el-col :lg="12" class="d-flex">
                            <p class="my-auto text-xs">Menampilkan {{ from }} sampai {{ to }} dari {{ total }}</p>
                        </el-col>
                        <el-col :lg="12" class="text-end">
                            <el-pagination class="float-end" background layout="prev, pager, next" :page-size="pageSize" :total="total" :current-page="page" @current-change="fetchData"/>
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
import { router, Link } from '@inertiajs/vue3';

const data = ref([]);
const isLoading = ref(true);
const togglingId = ref(null);
const searchKeyword = ref('');
const limit = ref(25);
const total = ref(0);
const from = ref(0);
const to = ref(0);
const page = ref(1);
const pageSize = ref(0);

const doSearch = _.debounce(() => {
    isLoading.value = true;
    fetchData();
}, 400);

const fetchData = async (pg = 1, sort = null, sortDir = null) => {
    try {
        page.value = pg;
        const response = await axios.get(route('admin.lowongan.data'), {
            params: {
                page: pg,
                limit: limit.value,
                q: searchKeyword.value,
                sort: sort,
                sortDir: sortDir
            }
        });
        if (response.status == 200) {
            data.value = response.data.data;
            page.value = response.data.current_page;
            total.value = response.data.total;
            pageSize.value = response.data.per_page;
            from.value = response.data.from || 0;
            to.value = response.data.to || 0;
        }
        isLoading.value = false;
    } catch (error) {
        console.error(error);
    }
};

const sortChange = (v) => {
    fetchData(1, v.prop, v.order);
};

const toggleStatus = async (row, isOpen) => {
    const nextStatus = isOpen ? 'buka' : 'tutup';
    togglingId.value = row.id;
    try {
        const res = await axios.post(route('admin.lowongan.status', { id: row.id }), {
            status: nextStatus,
        });
        row.status = nextStatus;
        ElMessage.success(res.data?.message || (isOpen ? 'Job opened.' : 'Job closed.'));
    } catch (error) {
        ElMessage.error(error?.response?.data?.message || 'Failed to update job status.');
    } finally {
        togglingId.value = null;
    }
};

const hapus = (id) => {
    ElMessageBox.confirm('Deleted job data cannot be restored!', 'Warning', {
        confirmButtonText: 'Yes, Delete!',
        cancelButtonText: 'Cancel',
        type: 'warning',
    }).then(() => {
        router.post(route('admin.lowongan.delete', { id: id }), { _method: 'delete' }, {
            onSuccess: () => {
                fetchData(1);
                ElMessage.success('Job deleted successfully!');
            },
            onError: (errors) => {
                const msg = Object.values(errors || {})[0] || 'Failed to delete job.';
                ElMessage.error(msg);
            },
        });
    }).catch(() => {});
};

onMounted(() => {
    fetchData();
});
</script>
