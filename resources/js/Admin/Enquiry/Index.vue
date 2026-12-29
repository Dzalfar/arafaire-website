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
                                    <td class="text-nowrap small text-muted">{{ formatDate(item.created_at) }}</td>
                                    <td class="fw-semibold text-nowrap">{{ item.name }}</td>
                                    <td class="text-nowrap">{{ item.phone }}</td>
                                    <td class="text-nowrap"><span class="badge bg-light text-dark border">{{ item.need_type }}</span></td>
                                    <td style="max-width: 240px;">
                                        <div
                                            v-if="item.note"
                                            class="note-preview-trigger"
                                            role="button"
                                            tabindex="0"
                                            @click="openNoteModal(item)"
                                            @keydown.enter.prevent="openNoteModal(item)"
                                        >
                                            <div class="note-preview-text small text-dark">{{ item.note }}</div>
                                            <span class="note-preview-cta">
                                                <i class="fa fa-eye me-1"></i>View Note
                                            </span>
                                        </div>
                                        <span v-else class="text-muted small">&mdash;</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span v-if="item.status === 'new'" class="badge bg-warning text-dark">New</span>
                                        <span v-else-if="item.status === 'account_created'" class="badge bg-success">
                                            Account: {{ item.client_account?.user?.username || 'Created' }}
                                        </span>
                                        <span v-else class="badge bg-secondary">Cancelled</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <el-button
                                                v-if="item.status === 'new'"
                                                type="success"
                                                size="small"
                                                title="Confirm & Create Client Account"
                                                @click="confirmEnquiry(item)"
                                            >
                                                <i class="fa fa-check me-1"></i> Confirm
                                            </el-button>
                                            <el-button
                                                v-if="item.status === 'new'"
                                                type="warning"
                                                size="small"
                                                plain
                                                title="Cancel Enquiry"
                                                @click="cancelEnquiry(item)"
                                            >
                                                Cancel
                                            </el-button>
                                            <el-button
                                                type="danger"
                                                size="small"
                                                plain
                                                title="Delete Enquiry"
                                                @click="deleteEnquiry(item)"
                                            >
                                                <i class="fa fa-trash"></i>
                                            </el-button>
                                        </div>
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

            <el-dialog v-model="noteModalVisible" title="Client Enquiry Notes" width="560px" class="enquiry-note-dialog">
                <div v-if="selectedNoteItem">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="fw-bold fs-5" style="color: #0E4D45;">{{ selectedNoteItem.name }}</div>
                            <div class="small text-muted mt-1">
                                <i class="far fa-clock me-1"></i>{{ formatDate(selectedNoteItem.created_at) }}
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark border">{{ selectedNoteItem.need_type }}</span>
                            <span v-if="selectedNoteItem.status === 'new'" class="badge bg-warning text-dark">New</span>
                            <span v-else-if="selectedNoteItem.status === 'account_created'" class="badge bg-success">Account Created</span>
                            <span v-else class="badge bg-secondary">Cancelled</span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3 mb-3 bg-light border">
                        <div class="small">
                            <span class="text-muted me-2">WhatsApp:</span>
                            <strong class="text-dark">{{ selectedNoteItem.phone }}</strong>
                        </div>
                        <el-button size="small" plain @click="copyText(selectedNoteItem.phone, 'WhatsApp number copied.')">
                            <i class="far fa-copy me-1"></i> Copy
                        </el-button>
                    </div>

                    <div class="small fw-semibold text-uppercase mb-2" style="color: #0E4D45; letter-spacing: 0.04em;">
                        Client Message / Notes
                    </div>
                    <div class="note-reading-box">
                        {{ selectedNoteItem.note }}
                    </div>
                </div>
                <template #footer>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 w-100">
                        <el-button plain @click="copyText(selectedNoteItem?.note, 'Notes copied.')">
                            <i class="far fa-copy me-1"></i> Copy Note
                        </el-button>
                        <div class="d-flex gap-2">
                            <el-button
                                v-if="selectedNoteItem?.status === 'new'"
                                type="success"
                                @click="confirmFromNoteModal"
                            >
                                <i class="fa fa-check me-1"></i> Confirm &amp; Create Account
                            </el-button>
                            <el-button type="primary" @click="noteModalVisible = false">Close</el-button>
                        </div>
                    </div>
                </template>
            </el-dialog>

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
const noteModalVisible = ref(false);
const selectedNoteItem = ref(null);

const openNoteModal = (item) => {
    selectedNoteItem.value = item;
    noteModalVisible.value = true;
};

const confirmFromNoteModal = () => {
    if (!selectedNoteItem.value) return;
    const item = selectedNoteItem.value;
    noteModalVisible.value = false;
    confirmEnquiry(item);
};

const copyText = async (text, successMsg = 'Copied.') => {
    if (!text) return;
    try {
        await navigator.clipboard.writeText(String(text));
        ElMessage.success(successMsg);
    } catch {
        ElMessage.info('Please copy manually.');
    }
};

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
            router.post(route('admin.enquiries.delete', item.id), { _method: 'delete' }, {
                onSuccess: () => ElMessage.success('Enquiry deleted.'),
                onError: () => ElMessage.error('Failed to delete enquiry.'),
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

<style scoped>
.note-preview-trigger {
    cursor: pointer;
    padding: 6px 10px;
    border-radius: 8px;
    border: 1px solid #e3ece9;
    background-color: #f8fbfa;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.note-preview-trigger:hover {
    background-color: #edf6f3;
    border-color: #1d7364;
}
.note-preview-text {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.4;
    word-break: break-word;
}
.note-preview-cta {
    display: inline-block;
    margin-top: 4px;
    font-size: 11px;
    font-weight: 600;
    color: #0e4d45;
}
.note-reading-box {
    background-color: #f4f9f7;
    border: 1px solid #ddebe6;
    border-radius: 10px;
    padding: 14px 16px;
    font-size: 14px;
    line-height: 1.7;
    color: #1e2e2c;
    white-space: pre-line;
    word-break: break-word;
    max-height: 360px;
    overflow-y: auto;
}
</style>
