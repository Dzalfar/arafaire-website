<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h3 class="h4 mb-0 fw-bold">Detail Biodata: {{ data.nama }} ({{ data.kode_pekerja }})</h3>
                    <small class="text-muted">Job: {{ data.lowongan?.posisi || '-' }} | Status: {{ data.status_label }}</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <Link :href="route('admin.pekerja.index')" class="btn btn-outline-secondary">
                        <i class="fa fa-arrow-left me-1"></i> Back
                    </Link>
                    <Link :href="route('admin.pekerja.edit', data.id)" class="btn btn-warning text-white">
                        <i class="fa fa-edit me-1"></i> Edit Biodata
                    </Link>
                    <a :href="route('admin.pekerja.pdf', data.id)" target="_blank" class="btn btn-danger">
                        <i class="fa fa-file-pdf me-1"></i> Open / Print PDF
                    </a>
                    <a :href="route('admin.pekerja.pdf', { id: data.id, download: 1 })" class="btn btn-dark">
                        <i class="fa fa-download me-1"></i> Download PDF
                    </a>
                </div>
            </div>

            <!-- Dokumen Internal Admin (KTP, Passport, SIM & Dokumen Lainnya - Admin Only) -->
            <div class="block rounded bordered mb-4">
                <div class="block-header py-2 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: #0E4D45;">
                    <h5 class="block-title text-white mb-0">
                        <i class="fa fa-folder-open me-2"></i> WORKER DOCUMENTS (KTP, PASSPORT, SIM &amp; OTHERS)
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark">Admin Only (Not Shown in PDF)</span>
                        <el-button
                            v-if="canManageDocuments"
                            type="success"
                            size="small"
                            @click="openUploadModal('other')"
                        >
                            <i class="fa fa-plus me-1"></i> Add Other Document
                        </el-button>
                    </div>
                </div>

                <div class="block-content p-4">
                    <!-- 3 Primary Document Slots: KTP, Passport, SIM -->
                    <el-row :gutter="20" class="mb-4">
                        <el-col
                            v-for="slot in primarySlots"
                            :key="slot.category"
                            :xs="24"
                            :md="8"
                            class="mb-3 mb-md-0"
                        >
                            <div class="doc-slot-card p-3 border rounded-3 bg-light h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="fw-bold text-dark">
                                            <i :class="slot.icon" class="me-1"></i> {{ slot.label }}
                                        </div>
                                        <span
                                            class="badge"
                                            :class="slot.hasFile ? 'bg-success' : 'bg-secondary'"
                                        >
                                            {{ slot.hasFile ? 'Uploaded' : 'Not Uploaded' }}
                                        </span>
                                    </div>

                                    <div v-if="slot.meta" class="small text-muted mb-2">
                                        {{ slot.meta }}
                                    </div>

                                    <div v-if="slot.category === 'sim'" class="mb-2">
                                        <span class="small text-muted me-1">Types:</span>
                                        <template v-if="data.sim && data.sim.length > 0">
                                            <span v-for="(item, idx) in data.sim" :key="idx" class="badge bg-primary me-1">{{ item }}</span>
                                        </template>
                                        <span v-else class="text-muted small">-</span>
                                    </div>

                                    <!-- Preview -->
                                    <div v-if="slot.hasFile" class="doc-preview-box mb-3 text-center">
                                        <img
                                            v-if="slot.isImage"
                                            :src="slot.viewUrl"
                                            :alt="slot.label"
                                            class="img-fluid rounded border"
                                            style="max-height: 190px; object-fit: contain; background: #fff;"
                                        />
                                        <div v-else class="p-4 rounded border bg-white text-center">
                                            <i class="fa fa-file-pdf fa-3x text-danger mb-2"></i>
                                            <div class="small fw-semibold text-truncate">{{ slot.fileName }}</div>
                                            <div class="text-muted" style="font-size: 11px;">{{ slot.fileSize }}</div>
                                        </div>
                                        <div v-if="slot.notes" class="small text-muted mt-2 text-start">
                                            <i class="fa fa-sticky-note me-1"></i>{{ slot.notes }}
                                        </div>
                                    </div>
                                    <div v-else class="p-4 mb-3 rounded border bg-white text-center text-muted small fst-italic">
                                        <i class="fa fa-cloud-upload-alt fa-2x mb-2 d-block opacity-50"></i>
                                        {{ slot.label }} has not been uploaded yet.
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="d-flex flex-wrap gap-1 pt-2 border-top">
                                    <template v-if="slot.hasFile">
                                        <a :href="slot.viewUrl" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye me-1"></i> View
                                        </a>
                                        <a :href="slot.downloadUrl" download class="btn btn-sm btn-primary">
                                            <i class="fa fa-download me-1"></i> Download
                                        </a>
                                    </template>
                                    <button
                                        v-if="canManageDocuments"
                                        type="button"
                                        class="btn btn-sm"
                                        :class="slot.hasFile ? 'btn-outline-success' : 'btn-success'"
                                        @click="openUploadModal(slot.category, slot.label)"
                                    >
                                        <i class="fa fa-upload me-1"></i> {{ slot.hasFile ? 'Replace' : 'Upload' }}
                                    </button>
                                    <button
                                        v-if="canManageDocuments && slot.docId"
                                        type="button"
                                        class="btn btn-sm btn-outline-danger ms-auto"
                                        title="Delete Document"
                                        @click="deleteDocument(slot.docId, slot.label)"
                                    >
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </el-col>
                    </el-row>

                    <!-- Other Custom Documents -->
                    <div class="pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-bold mb-0" style="color: #0E4D45;">
                                    <i class="fa fa-paperclip me-1"></i> Other Documents ({{ otherDocuments.length }})
                                </h6>
                                <small class="text-muted">Medical check-up, Kartu Keluarga, Visa / Work Permit, Certificates, etc.</small>
                            </div>
                        </div>

                        <div v-if="otherDocuments.length === 0" class="text-center text-muted small py-3 border rounded bg-light">
                            No additional documents uploaded yet.
                        </div>

                        <el-row v-else :gutter="16">
                            <el-col
                                v-for="doc in otherDocuments"
                                :key="doc.id"
                                :xs="24"
                                :md="12"
                                :lg="8"
                                class="mb-3"
                            >
                                <div class="p-3 border rounded-3 bg-white h-100 d-flex flex-column justify-content-between shadow-sm">
                                    <div>
                                        <div class="d-flex align-items-start gap-3 mb-2">
                                            <div class="flex-shrink-0">
                                                <img
                                                    v-if="doc.is_image"
                                                    :src="doc.url"
                                                    :alt="doc.title"
                                                    class="rounded border"
                                                    style="width: 60px; height: 60px; object-fit: cover;"
                                                />
                                                <div
                                                    v-else
                                                    class="rounded border d-flex align-items-center justify-content-center bg-light"
                                                    style="width: 60px; height: 60px;"
                                                >
                                                    <i class="fa fa-file-pdf fa-2x text-danger"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate" :title="doc.title">{{ doc.title }}</div>
                                                <div class="small text-muted">
                                                    <span class="badge bg-light text-dark border me-1">{{ doc.is_pdf ? 'PDF' : 'IMAGE' }}</span>
                                                    <span>{{ doc.formatted_size }}</span>
                                                </div>
                                                <div class="text-muted" style="font-size: 11px;">
                                                    {{ formatDate(doc.created_at) }}
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="doc.notes" class="small text-muted mb-2" style="white-space: pre-line;">
                                            {{ doc.notes }}
                                        </div>
                                    </div>
                                    <div class="d-flex gap-1 pt-2 border-top">
                                        <a :href="doc.url" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fa fa-eye me-1"></i> View
                                        </a>
                                        <a :href="doc.download_url" download class="btn btn-sm btn-primary">
                                            <i class="fa fa-download me-1"></i> Download
                                        </a>
                                        <button
                                            v-if="canManageDocuments"
                                            type="button"
                                            class="btn btn-sm btn-outline-danger ms-auto"
                                            title="Delete Document"
                                            @click="deleteDocument(doc.id, doc.title)"
                                        >
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </el-col>
                        </el-row>
                    </div>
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

            <!-- Upload Document Modal (Owner & Admin Brunei Only) -->
            <el-dialog
                v-if="canManageDocuments"
                v-model="uploadModalVisible"
                :title="uploadModalTitle"
                width="500px"
            >
                <el-form label-position="top" @submit.prevent="submitUpload">
                    <el-form-item v-if="uploadForm.category === 'other'" label="Document Name" required>
                        <el-input
                            v-model="uploadForm.title"
                            placeholder="e.g. Kartu Keluarga, Medical Check-up, Visa, Certificate..."
                        />
                    </el-form-item>

                    <el-form-item label="Select File (JPG, PNG, WEBP, or PDF — Max 5 MB)" required>
                        <input
                            ref="fileInputRef"
                            type="file"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                            @change="onFileSelected"
                        />
                        <div v-if="uploadPreviewUrl" class="mt-2 text-center">
                            <img :src="uploadPreviewUrl" alt="Preview" class="img-fluid rounded border" style="max-height: 180px;" />
                        </div>
                        <div v-else-if="uploadForm.file" class="mt-2 small text-muted">
                            <i class="fa fa-file-pdf text-danger me-1"></i> {{ uploadForm.file.name }}
                        </div>
                    </el-form-item>

                    <el-form-item label="Notes (Optional)">
                        <el-input
                            v-model="uploadForm.notes"
                            type="textarea"
                            :rows="2"
                            placeholder="Optional notes, expiry date, or remarks..."
                        />
                    </el-form-item>
                </el-form>

                <template #footer>
                    <el-button @click="uploadModalVisible = false" :disabled="uploading">Cancel</el-button>
                    <el-button type="primary" :loading="uploading" @click="submitUpload">
                        <i class="fa fa-upload me-1"></i> Upload Document
                    </el-button>
                </template>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage, ElMessageBox } from 'element-plus';

const props = defineProps({
    data: {
        type: Object,
        required: true,
    },
    documents: {
        type: Array,
        default: () => [],
    },
    canManageDocuments: {
        type: Boolean,
        default: false,
    },
});

const docList = ref([...(props.documents || [])]);

const findByCategory = (cat) => docList.value.find((d) => d.category === cat) || null;

const primarySlots = computed(() => {
    const ktpDoc = findByCategory('ktp');
    const passportDoc = findByCategory('passport');
    const simDoc = findByCategory('sim');

    const legacyPassportUrl = props.data.foto_passport_url || props.data.foto_passport || null;
    const legacySimUrl = props.data.foto_sim_url || props.data.foto_sim || null;

    return [
        {
            category: 'ktp',
            label: 'KTP (ID Card)',
            icon: 'fa fa-address-card text-success',
            meta: null,
            hasFile: Boolean(ktpDoc),
            docId: ktpDoc?.id || null,
            isImage: ktpDoc ? ktpDoc.is_image : false,
            viewUrl: ktpDoc?.url || null,
            downloadUrl: ktpDoc?.download_url || null,
            fileName: ktpDoc?.original_name || ktpDoc?.title || '',
            fileSize: ktpDoc?.formatted_size || '',
            notes: ktpDoc?.notes || '',
        },
        {
            category: 'passport',
            label: 'Passport',
            icon: 'fa fa-passport text-danger',
            meta: props.data.no_paspor ? `Passport No.: ${props.data.no_paspor}` : null,
            hasFile: Boolean(passportDoc || legacyPassportUrl),
            docId: passportDoc?.id || null,
            isImage: passportDoc ? passportDoc.is_image : true,
            viewUrl: passportDoc?.url || legacyPassportUrl,
            downloadUrl: passportDoc?.download_url || (props.data.foto_passport_url ? `${props.data.foto_passport_url}?download=1` : legacyPassportUrl),
            fileName: passportDoc?.original_name || 'Passport',
            fileSize: passportDoc?.formatted_size || '',
            notes: passportDoc?.notes || '',
        },
        {
            category: 'sim',
            label: 'SIM (Driving License)',
            icon: 'fa fa-id-card text-primary',
            meta: null,
            hasFile: Boolean(simDoc || legacySimUrl),
            docId: simDoc?.id || null,
            isImage: simDoc ? simDoc.is_image : true,
            viewUrl: simDoc?.url || legacySimUrl,
            downloadUrl: simDoc?.download_url || (props.data.foto_sim_url ? `${props.data.foto_sim_url}?download=1` : legacySimUrl),
            fileName: simDoc?.original_name || 'SIM',
            fileSize: simDoc?.formatted_size || '',
            notes: simDoc?.notes || '',
        },
    ];
});

const otherDocuments = computed(() => docList.value.filter((d) => d.category === 'other'));

// Upload modal state
const uploadModalVisible = ref(false);
const uploadModalTitle = ref('Upload Document');
const uploading = ref(false);
const fileInputRef = ref(null);
const uploadPreviewUrl = ref('');
const uploadForm = ref({
    category: 'other',
    title: '',
    notes: '',
    file: null,
});

const openUploadModal = (category, label = '') => {
    uploadForm.value = {
        category,
        title: category === 'other' ? '' : label,
        notes: '',
        file: null,
    };
    uploadPreviewUrl.value = '';
    if (fileInputRef.value) {
        fileInputRef.value.value = '';
    }
    uploadModalTitle.value = category === 'other'
        ? 'Add Other Document'
        : `Upload ${label}`;
    uploadModalVisible.value = true;
};

const onFileSelected = (e) => {
    const file = e.target.files?.[0] || null;
    uploadForm.value.file = file;
    uploadPreviewUrl.value = '';
    if (file && file.type && file.type.startsWith('image/')) {
        uploadPreviewUrl.value = URL.createObjectURL(file);
    }
};

const submitUpload = async () => {
    if (uploadForm.value.category === 'other' && !uploadForm.value.title.trim()) {
        ElMessage.warning('Please enter a document name.');
        return;
    }
    if (!uploadForm.value.file) {
        ElMessage.warning('Please select a file to upload.');
        return;
    }

    uploading.value = true;
    try {
        const fd = new FormData();
        fd.append('category', uploadForm.value.category);
        fd.append('title', uploadForm.value.title.trim());
        if (uploadForm.value.notes.trim()) {
            fd.append('notes', uploadForm.value.notes.trim());
        }
        fd.append('file', uploadForm.value.file);

        const res = await axios.post(route('admin.pekerja.documents.store', props.data.id), fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        const saved = res.data?.document;
        if (saved) {
            if (['ktp', 'passport', 'sim'].includes(saved.category)) {
                docList.value = docList.value.filter((d) => d.category !== saved.category);
            }
            docList.value.unshift(saved);
        }

        ElMessage.success(res.data?.message || 'Document uploaded successfully.');
        uploadModalVisible.value = false;
    } catch (err) {
        const msg = err?.response?.data?.message || 'Failed to upload document.';
        ElMessage.error(msg);
    } finally {
        uploading.value = false;
    }
};

const deleteDocument = (docId, label) => {
    ElMessageBox.confirm(`Delete document "${label}"?`, 'Delete Document', {
        type: 'warning',
        confirmButtonText: 'Yes, Delete',
        cancelButtonText: 'Cancel',
    }).then(async () => {
        try {
            await axios.post(route('admin.pekerja.documents.destroy', { id: props.data.id, docId }), { _method: 'DELETE' });
            docList.value = docList.value.filter((d) => d.id !== docId);
            ElMessage.success('Document deleted.');
        } catch (err) {
            ElMessage.error(err?.response?.data?.message || 'Failed to delete document.');
        }
    }).catch(() => {});
};

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('auto_pdf') === '1') {
        window.open(route('admin.pekerja.pdf', props.data.id), '_blank');
    }
});
</script>
