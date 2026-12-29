<template>
    <base-layout title="Client Accounts">
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Client Account Management</span>
            </div>

            <div class="block block-rounded mb-3">
                <div class="block-content block-content-full">
                    <form class="row g-2 align-items-end" @submit.prevent="applyFilter">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Search Username / Name / WhatsApp</label>
                            <el-input v-model="filterForm.search" placeholder="client-xxxx / name..." clearable />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1">Status</label>
                            <el-select v-model="filterForm.status" class="w-100" clearable placeholder="All Statuses">
                                <el-option label="Pending Login" value="pending_login" />
                                <el-option label="Active" value="active" />
                                <el-option label="Expired" value="expired" />
                                <el-option label="Disabled" value="disabled" />
                            </el-select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <el-button type="primary" native-type="submit">Filter</el-button>
                            <el-button @click="resetFilter">Reset</el-button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-content p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-vcenter mb-0">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Client Name</th>
                                    <th>WhatsApp No.</th>
                                    <th>Status</th>
                                    <th>First Login</th>
                                    <th>Expires At</th>
                                    <th>Selected Workers</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="accounts.data.length === 0">
                                    <td colspan="8" class="text-center text-muted py-4">No client accounts yet.</td>
                                </tr>
                                <tr v-for="acc in accounts.data" :key="acc.id">
                                    <td class="fw-semibold"><code>{{ acc.user?.username }}</code></td>
                                    <td>{{ acc.user?.nama || '-' }}</td>
                                    <td>{{ acc.enquiry?.phone || '-' }}</td>
                                    <td>
                                        <span v-if="acc.status === 'pending_login'" class="badge bg-info text-dark">Pending Login</span>
                                        <span v-else-if="acc.status === 'active'" class="badge bg-success">Active</span>
                                        <span v-else-if="acc.status === 'hired'" class="badge bg-primary">Hired</span>
                                        <span v-else-if="acc.status === 'expired'" class="badge bg-secondary">Expired</span>
                                        <span v-else class="badge bg-danger">Disabled</span>
                                    </td>
                                    <td class="small">{{ formatDate(acc.first_login_at) }}</td>
                                    <td class="small">{{ formatDate(acc.expires_at) }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ acc.selections?.length || 0 }} / 4</span>
                                        <div v-if="acc.selections?.length" class="small text-muted mt-1">
                                            {{ acc.selections.map(s => s.pekerja?.nama).filter(Boolean).join(', ') }}
                                        </div>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <el-button size="small" type="warning" plain @click="resetPass(acc)">
                                            Reset Password
                                        </el-button>
                                        <el-button
                                            size="small"
                                            :type="acc.status === 'disabled' ? 'success' : 'info'"
                                            plain
                                            @click="toggleAccount(acc)"
                                        >
                                            {{ acc.status === 'disabled' ? 'Enable' : 'Disable' }}
                                        </el-button>
                                        <el-button size="small" type="danger" plain @click="deleteAccount(acc)">
                                            Delete
                                        </el-button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div v-if="accounts.links?.length > 3" class="d-flex justify-content-center mt-3 gap-1 flex-wrap">
                <Link
                    v-for="(link, idx) in accounts.links"
                    :key="idx"
                    :href="link.url || '#'"
                    class="btn btn-sm"
                    :class="[link.active ? 'btn-primary' : 'btn-outline-secondary', !link.url ? 'disabled' : '']"
                    v-html="link.label"
                />
            </div>

            <el-dialog v-model="credentialsModal" title="New Client Account Password" width="520px">
                <div v-if="credentialsData">
                    <div class="p-3 rounded border bg-light">
                        <div class="mb-2"><strong>Client Name:</strong> {{ credentialsData.client_name }}</div>
                        <div class="mb-2"><strong>Portal URL:</strong> <code>{{ credentialsData.portal_url }}</code></div>
                        <div class="mb-2"><strong>Username:</strong> <code>{{ credentialsData.username }}</code></div>
                        <div class="mb-2"><strong>New Password:</strong> <code>{{ credentialsData.password }}</code></div>
                        <div><strong>Validity:</strong> {{ credentialsData.valid_days }} days from first login</div>
                    </div>
                </div>
                <template #footer>
                    <a
                        v-if="credentialsData?.wa_url"
                        :href="credentialsData.wa_url"
                        target="_blank"
                        class="btn btn-success"
                    >
                        <i class="fab fa-whatsapp me-1"></i> Send via WhatsApp
                    </a>
                    <el-button type="primary" class="ms-2" @click="credentialsModal = false">Close</el-button>
                </template>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';

const props = defineProps({
    accounts: Object,
    filters: Object,
    generatedCredentials: Object,
});

const filterForm = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
});

const credentialsModal = ref(Boolean(props.generatedCredentials));
const credentialsData = ref(props.generatedCredentials || null);

watch(() => props.generatedCredentials, (val) => {
    if (val) {
        credentialsData.value = val;
        credentialsModal.value = true;
    }
});

const applyFilter = () => {
    router.get(route('admin.client-accounts.index'), filterForm.value, { preserveState: true });
};

const resetFilter = () => {
    filterForm.value = { search: '', status: '' };
    applyFilter();
};

const resetPass = (acc) => {
    ElMessageBox.confirm(`Reset password for ${acc.user?.username}?`, 'Reset Password', { type: 'warning' })
        .then(() => {
            router.post(route('admin.client-accounts.reset-password', acc.id));
        }).catch(() => {});
};

const toggleAccount = (acc) => {
    router.post(route('admin.client-accounts.toggle', acc.id), {}, {
        onSuccess: () => ElMessage.success('Account status updated.'),
    });
};

const deleteAccount = (acc) => {
    ElMessageBox.confirm(`Permanently delete account ${acc.user?.username}?`, 'Delete Account', { type: 'warning' })
        .then(() => {
            router.post(route('admin.client-accounts.delete', acc.id), { _method: 'delete' }, {
                onSuccess: () => ElMessage.success('Account deleted.'),
                onError: () => ElMessage.error('Failed to delete account.'),
            });
        }).catch(() => {});
};

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};
</script>
