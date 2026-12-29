<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="h4 mb-0 fw-bold">Admin Staff &amp; WhatsApp Settings</h3>
                    <small class="text-muted">Manage admin accounts and role permissions</small>
                </div>
                <div class="space-x-1">
                    <Link :href="route('admin.staff.create')" class="btn btn-primary">
                        <i class="fa fa-plus me-1"></i> Add Staff
                    </Link>
                </div>
            </div>

            <div class="block rounded bordered">
                <div class="block-content p-0">
                    <el-table :data="data" class="w-100" v-loading="isLoading" header-cell-class-name="bg-body text-dark">
                        <el-table-column prop="nama" label="Admin Name" min-width="180" />
                        <el-table-column prop="username" label="Username" width="150" />
                        <el-table-column prop="email" label="Email" min-width="180" />
                        <el-table-column prop="no_wa" label="WhatsApp Number" min-width="220">
                            <template #default="scope">
                                <span class="badge bg-success fs-6">
                                    <i class="fab fa-whatsapp me-1"></i> {{ scope.row.no_wa || '6738927926' }}
                                </span>
                            </template>
                        </el-table-column>
                        <el-table-column prop="level_label" label="Role" width="150" />
                        <el-table-column label="Actions" align="center" width="200">
                            <template #default="scope">
                                <Link :href="route('admin.staff.edit', { id: scope.row.id })" class="btn btn-sm btn-warning text-white me-1">
                                    <i class="fa fa-edit me-1"></i> Edit
                                </Link>
                                <button
                                    v-if="scope.row.id !== currentUserId"
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    @click="deleteStaff(scope.row)"
                                >
                                    <i class="fa fa-trash me-1"></i> Delete
                                </button>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';
import { Link, usePage } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';

const page = usePage();
const currentUserId = computed(() => page.props.user?.id);

const data = ref([]);
const isLoading = ref(true);

const fetchData = async () => {
    isLoading.value = true;
    try {
        const res = await axios.get(route('admin.staff.data'), { params: { page: 1, limit: 25 } });
        data.value = res.data.data || res.data;
    } finally {
        isLoading.value = false;
    }
};

const deleteStaff = async (row) => {
    try {
        await ElMessageBox.confirm(
            `Are you sure you want to delete staff account "${row.nama}" (${row.username})? This action cannot be undone.`,
            'Delete Staff Account',
            {
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                type: 'warning',
            }
        );
    } catch {
        return;
    }

    try {
        const res = await axios.post(route('admin.staff.delete', { id: row.id }), { _method: 'DELETE' });
        if (res.data?.failed) {
            ElMessage.error(res.data.errors || 'Failed to delete staff account.');
            return;
        }
        ElMessage.success('Staff account deleted successfully.');
        await fetchData();
    } catch (err) {
        ElMessage.error(err.response?.data?.errors || 'Failed to delete staff account.');
    }
};

onMounted(() => {
    fetchData();
});
</script>
