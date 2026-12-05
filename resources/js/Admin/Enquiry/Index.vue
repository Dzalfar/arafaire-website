<template>
    <base-layout title="Client Enquiries">
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Client Enquiries (Prospective Employers)</span>
            </div>

            <div class="block block-rounded mb-3">
                <div class="block-content block-content-full">
                    <form class="row g-2 align-items-end" @submit.prevent="applyFilter">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Search Name / WhatsApp / Need</label>
                            <el-input v-model="filterForm.search" placeholder="Type keyword..." clearable />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1">Status</label>
                            <el-select v-model="filterForm.status" class="w-100" clearable placeholder="All Statuses">
                                <el-option label="New" value="new" />
                                <el-option label="Account Created" value="account_created" />
                                <el-option label="Cancelled" value="cancelled" />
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
                                    <th>Date</th>
                                    <th>Client Name</th>
                                    <th>WhatsApp No.</th>
                                    <th>Requirement</th>
                                    <th>Notes</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="enquiries.data.length === 0">
                                    <td colspan="7" class="text-center text-muted py-4">No client enquiries yet.</td>
                                </tr>
                                <tr v-for="item in enquiries.data" :key="item.id">
                                    <td class="text-nowrap small">{{ formatDate(item.created_at) }}</td>
                                    <td class="fw-semibold">{{ item.name }}</td>
                                    <td>{{ item.phone }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ item.need_type }}</span></td>
                                    <td class="small">{{ item.note || '-' }}</td>
                                    <td>
                                        <span v-if="item.status === 'new'" class="badge bg-warning text-dark">New</span>
                                        <span v-else-if="item.status === 'account_created'" class="badge bg-success">
                                            Account: {{ item.client_account?.user?.username || 'Created' }}
                                        </span>
                                        <span v-else class="badge bg-secondary">Cancelled</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <el-button
                                            v-if="item.status === 'new'"
                                            type="success"
                                            size="small"
                                            @click="confirmEnquiry(item)"
                                        >
                                            Confirm &amp; Create Account
                                        </el-button>
                                        <el-button
                                            v-if="item.status === 'new'"
                                            type="warning"
                                            size="small"
                                            plain
                                            @click="cancelEnquiry(item)"
                                        >
                                            Cancel
                                        </el-button>
                                        <el-button
                                            type="danger"
                                            size="small"
                                            plain
                                            @click="deleteEnquiry(item)"
                                        >
                                            Delete
                                        </el-button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div v-if="enquiries.links?.length > 3" class="d-flex justify-content-center mt-3 gap-1 flex-wrap">
                <Link
                    v-for="(link, idx) in enquiries.links"
                    :key="idx"
                    :href="link.url || '#'"
                    class="btn btn-sm"
                    :class="[link.active ? 'btn-primary' : 'btn-outline-secondary', !link.url ? 'disabled' : '']"
                    v-html="link.label"
                />
            </div>

            <el-dialog v-model="credentialsModal" title="Client Account Credentials Created" width="520px">
                <div v-if="credentialsData" class="space-y-3">
                    <el-alert
                        type="success"
                        :closable="false"
                        title="Save or send these credentials to the client via WhatsApp. Password is shown only once."
                        class="mb-3"
                    />
                    <div class="p-3 rounded border bg-light">
                        <div class="mb-2"><strong>Client Name:</strong> {{ credentialsData.client_name }}</div>
                        <div class="mb-2"><strong>Portal URL:</strong> <code>{{ credentialsData.portal_url }}</code></div>
                        <div class="mb-2"><strong>Username:</strong> <code>{{ credentialsData.username }}</code></div>
                        <div class="mb-2"><strong>Password:</strong> <code>{{ credentialsData.password }}</code></div>
                        <div><strong>Validity:</strong> {{ credentialsData.valid_days }} days from first login</div>
                    </div>
                </div>
                <template #footer>
                    <el-button @click="copyCredentials">Copy Text</el-button>
                    <a
                        v-if="credentialsData?.wa_url"
                        :href="credentialsData.wa_url"
                        target="_blank"
                        class="btn btn-success ms-2"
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
    enquiries: Object,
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
    router.get(route('admin.enquiries.index'), filterForm.value, { preserveState: true });
};

const resetFilter = () => {
    filterForm.value = { search: '', status: '' };
    applyFilter();
};

const confirmEnquiry = (item) => {
    ElMessageBox.confirm(
        `Create a client account for "${item.name}" (${item.phone})?`,
        'Confirm Enquiry',
        { type: 'info', confirmButtonText: 'Yes, Create Account', cancelButtonText: 'Cancel' }
    ).then(() => {
        router.post(route('admin.enquiries.confirm', item.id), {}, {
            onError: () => ElMessage.error('Failed to create client account.'),
        });
    }).catch(() => {});
};

const cancelEnquiry = (item) => {
    router.post(route('admin.enquiries.cancel', item.id), {}, {
        onSuccess: () => ElMessage.success('Enquiry marked as cancelled.'),
    });
};

const deleteEnquiry = (item) => {
    ElMessageBox.confirm(`Delete enquiry from "${item.name}"?`, 'Delete Enquiry', { type: 'warning' })
        .then(() => {
            router.delete(route('admin.enquiries.delete', item.id), {
                onSuccess: () => ElMessage.success('Enquiry deleted.'),
            });
        }).catch(() => {});
};

const copyCredentials = async () => {
    if (!credentialsData.value) return;
    const d = credentialsData.value;
    const text = `Portal: ${d.portal_url}\nUsername: ${d.username}\nPassword: ${d.password}\nValid for: ${d.valid_days} days from first login.`;
    try {
        await navigator.clipboard.writeText(text);
        ElMessage.success('Credentials copied.');
    } catch {
        ElMessage.info('Please copy manually from the credentials box.');
    }
};

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};
</script>
