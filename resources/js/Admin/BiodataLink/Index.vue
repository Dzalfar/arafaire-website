<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Country Biodata Links</h2>
                    <small class="text-muted">Owner Only — create &amp; manage biodata submission links for partner countries</small>
                </div>
                <div class="d-flex gap-2">
                    <el-button type="default" @click="showCountryModal = true">
                        <i class="fa fa-globe me-1"></i> Add Country
                    </el-button>
                    <el-button type="primary" @click="showLinkModal = true">
                        <i class="fa fa-link me-1"></i> Create New Country Link
                    </el-button>
                </div>
            </div>

            <div class="block rounded bordered">
                <div class="block-content p-0">
                    <el-table :data="links" class="w-100" header-cell-class-name="bg-body text-dark">
                        <el-table-column type="index" width="55" />
                        <el-table-column label="Country" min-width="160">
                            <template #default="scope">
                                <span class="fw-bold">{{ scope.row.country?.name || '-' }}</span>
                                <span class="badge bg-secondary ms-2">{{ scope.row.country?.iso_code }}</span>
                            </template>
                        </el-table-column>
                        <el-table-column label="Biodata Page Link" min-width="340">
                            <template #default="scope">
                                <div class="d-flex align-items-center gap-2">
                                    <code class="text-primary small text-truncate" style="max-width: 220px;">{{ fullUrl(scope.row.token) }}</code>
                                    <el-button size="small" @click="copyUrl(scope.row.token)">
                                        <i class="fa fa-copy me-1"></i> Copy
                                    </el-button>
                                    <a
                                        :href="fullUrl(scope.row.token)"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Open Biodata Link"
                                    >
                                        <i class="fa fa-external-link-alt"></i>
                                    </a>
                                </div>
                            </template>
                        </el-table-column>
                        <el-table-column prop="submissions_count" label="Submissions" width="110" align="center" />
                        <el-table-column label="Status" width="110" align="center">
                            <template #default="scope">
                                <el-tag :type="scope.row.is_active ? 'success' : 'danger'">
                                    {{ scope.row.is_active ? 'Active' : 'Inactive' }}
                                </el-tag>
                            </template>
                        </el-table-column>
                        <el-table-column label="Actions" width="270" align="center">
                            <template #default="scope">
                                <div class="d-flex justify-content-center gap-1 flex-wrap">
                                    <el-button size="small" :type="scope.row.is_active ? 'warning' : 'success'" plain @click="toggleLink(scope.row.id)">
                                        {{ scope.row.is_active ? 'Disable' : 'Enable' }}
                                    </el-button>
                                    <el-button size="small" type="primary" plain @click="regenerateLink(scope.row.id)">
                                        <i class="fa fa-sync me-1"></i> New Token
                                    </el-button>
                                    <el-button size="small" type="danger" plain @click="deleteLink(scope.row.id)">
                                        <i class="fa fa-trash"></i>
                                    </el-button>
                                </div>
                            </template>
                        </el-table-column>
                    </el-table>
                </div>
            </div>

            <!-- Modal Create Link -->
            <el-dialog v-model="showLinkModal" title="Create Country Biodata Link" width="440px">
                <el-form label-position="top" @submit.prevent="createLink">
                    <el-form-item label="Select Country" required>
                        <el-select v-model="linkForm.country_id" placeholder="Select country..." class="w-100">
                            <el-option v-for="c in countries" :key="c.id" :label="`${c.name} (${c.iso_code})`" :value="c.id" />
                        </el-select>
                    </el-form-item>
                    <el-form-item label="Expiry Date (Optional)">
                        <el-input type="date" v-model="linkForm.expires_at" />
                    </el-form-item>
                    <div class="text-end">
                        <el-button @click="showLinkModal = false" :disabled="savingLink">Cancel</el-button>
                        <el-button type="primary" native-type="submit" :loading="savingLink">Create Link</el-button>
                    </div>
                </el-form>
            </el-dialog>

            <!-- Modal Add Country -->
            <el-dialog v-model="showCountryModal" title="Add New Country" width="420px">
                <el-form label-position="top" @submit.prevent="createCountry">
                    <el-form-item label="Country Name" required>
                        <el-input v-model="countryForm.name" placeholder="e.g. Philippines" />
                    </el-form-item>
                    <el-form-item label="ISO Code (2 Letters)" required>
                        <el-input v-model="countryForm.iso_code" placeholder="e.g. PH" maxlength="5" />
                    </el-form-item>
                    <div class="text-end">
                        <el-button @click="showCountryModal = false" :disabled="savingCountry">Cancel</el-button>
                        <el-button type="primary" native-type="submit" :loading="savingCountry">Save Country</el-button>
                    </div>
                </el-form>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';

defineProps({
    countries: { type: Array, default: () => [] },
    links: { type: Array, default: () => [] },
});

const showLinkModal = ref(false);
const showCountryModal = ref(false);
const savingLink = ref(false);
const savingCountry = ref(false);
const linkForm = ref({ country_id: '', expires_at: '' });
const countryForm = ref({ name: '', iso_code: '' });

const fullUrl = (token) => `${window.location.origin}/biodata/${token}`;

const copyUrl = async (token) => {
    const url = fullUrl(token);
    try {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(url);
        } else {
            const ta = document.createElement('textarea');
            ta.value = url;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
        }
        ElMessage.success('Link copied to clipboard!');
    } catch {
        ElMessage.info(`Please copy manually: ${url}`);
    }
};

const createLink = () => {
    if (!linkForm.value.country_id) {
        ElMessage.warning('Please select a country first.');
        return;
    }
    savingLink.value = true;
    router.post(route('admin.biodata-links.store'), linkForm.value, {
        onSuccess: () => {
            showLinkModal.value = false;
            linkForm.value = { country_id: '', expires_at: '' };
            ElMessage.success('Country link created successfully!');
        },
        onError: (errors) => {
            const msg = Object.values(errors || {})[0] || 'Failed to create country link.';
            ElMessage.error(msg);
        },
        onFinish: () => {
            savingLink.value = false;
        },
    });
};

const createCountry = () => {
    if (!countryForm.value.name.trim() || !countryForm.value.iso_code.trim()) {
        ElMessage.warning('Please fill in Country Name and ISO Code.');
        return;
    }
    savingCountry.value = true;
    router.post(route('admin.biodata-links.country'), countryForm.value, {
        onSuccess: () => {
            showCountryModal.value = false;
            countryForm.value = { name: '', iso_code: '' };
            ElMessage.success('Country added successfully!');
        },
        onError: (errors) => {
            const msg = Object.values(errors || {})[0] || 'Failed to add country.';
            ElMessage.error(msg);
        },
        onFinish: () => {
            savingCountry.value = false;
        },
    });
};

const toggleLink = (id) => {
    router.post(route('admin.biodata-links.toggle', id), {}, {
        onSuccess: () => ElMessage.success('Link status updated.'),
        onError: () => ElMessage.error('Failed to update link status.'),
    });
};

const regenerateLink = (id) => {
    ElMessageBox.confirm('Old link will stop working. Continue?', 'Regenerate Token', { type: 'warning' })
        .then(() => {
            router.post(route('admin.biodata-links.regenerate', id), {}, {
                onSuccess: () => ElMessage.success('New token generated successfully!'),
                onError: () => ElMessage.error('Failed to regenerate token.'),
            });
        }).catch(() => {});
};

const deleteLink = (id) => {
    ElMessageBox.confirm('Delete this country biodata link?', 'Confirmation', { type: 'warning' })
        .then(() => {
            router.post(route('admin.biodata-links.delete', id), { _method: 'delete' }, {
                onSuccess: () => ElMessage.success('Link deleted.'),
                onError: () => ElMessage.error('Failed to delete link.'),
            });
        }).catch(() => {});
};
</script>
