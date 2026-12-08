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
                        <el-table-column label="Biodata Page Link" min-width="320">
                            <template #default="scope">
                                <div class="d-flex align-items-center gap-2">
                                    <code class="text-primary small text-truncate" style="max-width: 260px;">{{ fullUrl(scope.row.token) }}</code>
                                    <el-button size="small" @click="copyUrl(scope.row.token)">
                                        <i class="fa fa-copy me-1"></i> Copy
                                    </el-button>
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
                <el-form label-position="top">
                    <el-form-item label="Select Country" required>
                        <el-select v-model="linkForm.country_id" placeholder="Select country..." class="w-100">
                            <el-option v-for="c in countries" :key="c.id" :label="`${c.name} (${c.iso_code})`" :value="c.id" />
                        </el-select>
                    </el-form-item>
                    <el-form-item label="Expiry Date (Optional)">
                        <el-input type="date" v-model="linkForm.expires_at" />
                    </el-form-item>
                    <div class="text-end">
                        <el-button @click="showLinkModal = false">Cancel</el-button>
                        <el-button type="primary" @click="createLink">Create Link</el-button>
                    </div>
                </el-form>
            </el-dialog>

            <!-- Modal Add Country -->
            <el-dialog v-model="showCountryModal" title="Add New Country" width="420px">
                <el-form label-position="top">
                    <el-form-item label="Country Name" required>
                        <el-input v-model="countryForm.name" placeholder="e.g. Philippines" />
                    </el-form-item>
                    <el-form-item label="ISO Code (2 Letters)" required>
                        <el-input v-model="countryForm.iso_code" placeholder="e.g. PH" maxlength="5" />
                    </el-form-item>
                    <div class="text-end">
                        <el-button @click="showCountryModal = false">Cancel</el-button>
                        <el-button type="primary" @click="createCountry">Save Country</el-button>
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
const linkForm = ref({ country_id: '', expires_at: '' });
const countryForm = ref({ name: '', iso_code: '' });

const fullUrl = (token) => `${window.location.origin}/biodata/${token}`;

const copyUrl = async (token) => {
    await navigator.clipboard.writeText(fullUrl(token));
    ElMessage.success('Link copied to clipboard!');
};

const createLink = () => {
    router.post(route('admin.biodata-links.store'), linkForm.value, {
        onSuccess: () => {
            showLinkModal.value = false;
            linkForm.value = { country_id: '', expires_at: '' };
            ElMessage.success('Country link created successfully!');
        },
    });
};

const createCountry = () => {
    router.post(route('admin.biodata-links.country'), countryForm.value, {
        onSuccess: () => {
            showCountryModal.value = false;
            countryForm.value = { name: '', iso_code: '' };
            ElMessage.success('Country added successfully!');
        },
    });
};

const toggleLink = (id) => {
    router.post(route('admin.biodata-links.toggle', id), {}, {
        onSuccess: () => ElMessage.success('Status link diperbarui.'),
    });
};

const regenerateLink = (id) => {
    ElMessageBox.confirm('Link lama tidak akan bisa dipakai lagi. Lanjutkan?', 'Regenerate Token', { type: 'warning' })
        .then(() => {
            router.post(route('admin.biodata-links.regenerate', id), {}, {
                onSuccess: () => ElMessage.success('New token generated successfully!'),
            });
        }).catch(() => {});
};

const deleteLink = (id) => {
    ElMessageBox.confirm('Delete this country biodata link?', 'Confirmation', { type: 'warning' })
        .then(() => {
            router.delete(route('admin.biodata-links.delete', id), {
                onSuccess: () => ElMessage.success('Link deleted.'),
            });
        }).catch(() => {});
};
</script>
