<template>
    <base-layout title="Candidate Catalog - Client Portal">
        <section class="py-4" style="background: #F4F9F7; min-height: 85vh;">
            <div class="container">
                <!-- Account Status Banner -->
                <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: #0E4D45; color: #FFFFFF;">
                    <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="small text-white-50">Client Portal • {{ account.username }}</div>
                            <h2 class="h5 fw-bold mb-1 text-white">Welcome, {{ account.nama }}</h2>
                            <div class="small" style="color: #D4AF37;">
                                <i class="fa fa-clock me-1"></i>
                                <span v-if="account.status === 'hired'">Active Account (Placement in Progress)</span>
                                <span v-else>
                                    Time remaining: <strong>{{ countdownText }}</strong>
                                    <span class="text-white-50 ms-1">({{ formatDate(account.expires_at) }})</span>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-light text-dark px-3 py-2 fs-6">
                                Selected: {{ selections.length }} / 4
                            </span>
                            <button
                                type="button"
                                class="btn btn-warning fw-semibold text-dark"
                                :disabled="schedulableSelections.length === 0"
                                :title="schedulableSelections.length === 0 ? 'Select an available candidate first to request an interview' : 'Set preferred interview time'"
                                @click="openInterviewModal(null)"
                            >
                                <i class="fa fa-calendar-check me-1"></i>
                                Request Interview
                            </button>
                            <button
                                type="button"
                                class="btn btn-outline-light btn-sm"
                                :disabled="selections.length === 0 || contacting"
                                @click="contactAdmin"
                                title="Optional: Chat Admin via WhatsApp"
                            >
                                <i class="fab fa-whatsapp me-1"></i>
                                {{ contacting ? 'Opening...' : 'Chat WA' }}
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm" @click="logout">
                                Logout
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Selected Workers & Interview Status Bar -->
                <div v-if="selections.length > 0" class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                            <div class="fw-semibold small" style="color: #0E4D45;">
                                Your Selected Candidates &amp; Interview Status ({{ selections.length }}/4):
                            </div>
                            <button
                                v-if="schedulableSelections.length > 0"
                                type="button"
                                class="btn btn-sm btn-outline-primary"
                                @click="openInterviewModal(null)"
                            >
                                <i class="fa fa-calendar-alt me-1"></i> Set / Update Interview Time
                            </button>
                        </div>
                        <div class="row g-2">
                            <div v-for="sel in selections" :key="sel.id" class="col-12 col-md-6">
                                <div class="p-2 px-3 rounded-3 border bg-light d-flex justify-content-between align-items-start gap-2 h-100">
                                    <div class="small">
                                        <div class="fw-semibold" style="color: #0E4D45;">
                                            {{ sel.pekerja?.nama }}
                                            <span class="text-muted fw-normal">({{ sel.pekerja?.kode_pekerja || '#' + sel.pekerja_id }})</span>
                                        </div>
                                        <div class="mt-1 d-flex flex-wrap align-items-center gap-1">
                                            <span v-if="sel.status === 'pending'" class="badge bg-warning text-dark">
                                                Awaiting Interview Time
                                            </span>
                                            <span v-else-if="sel.status === 'interview_requested'" class="badge bg-info text-dark">
                                                <i class="fa fa-clock me-1"></i> Interview Requested
                                            </span>
                                            <span v-else-if="sel.status === 'interview_scheduled'" class="badge bg-primary">
                                                <i class="fa fa-calendar-check me-1"></i> Interview Confirmed
                                            </span>
                                            <span v-else-if="sel.status === 'processed'" class="badge bg-success">
                                                Hired / Placed
                                            </span>
                                            <span v-else class="badge bg-secondary">Cancelled</span>

                                            <span v-if="sel.interview_method" class="badge bg-white text-dark border">
                                                {{ formatMethod(sel.interview_method) }}
                                            </span>
                                        </div>

                                        <div v-if="sel.status === 'interview_scheduled' && sel.scheduled_at" class="mt-1 text-primary fw-semibold">
                                            Confirmed: {{ formatDate(sel.scheduled_at) }}
                                            <span v-if="sel.interview_link" class="ms-1">
                                                • <a :href="formatExternalLink(sel.interview_link)" target="_blank" rel="noopener">Open Meeting Link</a>
                                            </span>
                                        </div>
                                        <div v-else-if="sel.preferred_date" class="mt-1 text-muted">
                                            Requested: {{ sel.preferred_date }} {{ sel.preferred_time || '' }}
                                        </div>
                                        <div v-if="sel.admin_notes" class="mt-1 text-muted fst-italic">
                                            Admin note: {{ sel.admin_notes }}
                                        </div>
                                    </div>
                                    <button
                                        v-if="sel.status !== 'processed'"
                                        type="button"
                                        class="btn-close mt-1"
                                        style="font-size: 10px;"
                                        title="Remove from selection"
                                        @click="toggleSelection(sel.pekerja_id)"
                                    ></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <form class="row g-2 align-items-end" @submit.prevent="applyFilter">
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Search Name / Code / Skill</label>
                                <el-input v-model="filterForm.search" placeholder="Search candidates..." clearable />
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Origin Country</label>
                                <el-select v-model="filterForm.country_id" class="w-100" clearable placeholder="All" @change="applyFilter">
                                    <el-option v-for="c in countries" :key="c.id" :label="c.name" :value="c.id" />
                                </el-select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Job Category</label>
                                <el-select v-model="filterForm.lowongan_id" class="w-100" clearable placeholder="All" @change="applyFilter">
                                    <el-option v-for="l in lowonganList" :key="l.id" :label="l.posisi" :value="l.id" />
                                </el-select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Religion</label>
                                <el-select v-model="filterForm.agama" class="w-100" clearable placeholder="All" @change="applyFilter">
                                    <el-option label="Islam" value="Islam" />
                                    <el-option label="Christian" value="Kristen" />
                                    <el-option label="Catholic" value="Katolik" />
                                    <el-option label="Hindu" value="Hindu" />
                                    <el-option label="Buddhist" value="Buddha" />
                                </el-select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small mb-1">Age Range</label>
                                <el-select v-model="filterForm.age_range" class="w-100" clearable placeholder="All" @change="applyFilter">
                                    <el-option label="18 - 25 yrs" value="18-25" />
                                    <el-option label="26 - 35 yrs" value="26-35" />
                                    <el-option label="36+ yrs" value="36+" />
                                </el-select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small mb-1">Work Experience</label>
                                <el-input v-model="filterForm.pengalaman" placeholder="e.g. Malaysia / Elderly..." clearable />
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <el-button type="primary" native-type="submit" class="w-100">Filter</el-button>
                                <el-button @click="resetFilter">Reset</el-button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Worker Cards Grid -->
                <div v-if="pekerja.data.length === 0" class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                    No candidates match your filter criteria.
                </div>

                <div class="row g-3">
                    <div v-for="w in pekerja.data" :key="w.id" class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="position-relative" style="aspect-ratio: 3 / 4; background: #E9F2EE; overflow: hidden;">
                                <img
                                    :src="w.foto || '/images/placeholder.png'"
                                    :alt="w.nama"
                                    loading="lazy"
                                    class="w-100 h-100"
                                    style="object-fit: cover; object-position: center top; display: block;"
                                />
                                <span
                                    v-if="w.country"
                                    class="badge position-absolute top-0 start-0 m-2"
                                    style="background: #0E4D45;"
                                >
                                    {{ w.country.name }}
                                </span>
                                <span class="badge position-absolute top-0 end-0 m-2 bg-success">
                                    Available
                                </span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <div class="small text-muted">{{ w.kode_pekerja || 'ID #' + w.id }} • {{ w.lowongan?.posisi || '-' }}</div>
                                <h3 class="h6 fw-bold mb-1" style="color: #0E4D45;">{{ w.nama }}</h3>
                                <div class="small text-muted mb-3">
                                    Age: {{ w.umur_hitung || w.umur || '-' }} yrs • {{ w.agama || '-' }} • {{ w.pendidikan_terakhir || '-' }}
                                </div>
                                <div class="mt-auto d-flex flex-column gap-2">
                                    <div class="d-flex gap-2">
                                        <Link :href="route('portal.pekerja.show', w.id)" class="btn btn-outline-secondary btn-sm flex-grow-1">
                                            Details
                                        </Link>
                                        <a :href="route('portal.pekerja.pdf', w.id)" target="_blank" class="btn btn-outline-danger btn-sm">
                                            <i class="fa fa-file-pdf"></i> PDF
                                        </a>
                                    </div>
                                    <button
                                        type="button"
                                        class="btn btn-sm fw-semibold"
                                        :class="isSelected(w.id) ? 'btn-success' : 'btn-outline-success'"
                                        @click="toggleSelection(w.id, w)"
                                    >
                                        <i :class="isSelected(w.id) ? 'fa fa-check me-1' : 'fa fa-plus me-1'"></i>
                                        {{ isSelected(w.id) ? 'Selected' : 'Select Candidate' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div v-if="pekerja.links?.length > 3" class="d-flex justify-content-center mt-4 gap-1 flex-wrap">
                    <Link
                        v-for="(link, idx) in pekerja.links"
                        :key="idx"
                        :href="link.url || '#'"
                        class="btn btn-sm"
                        :class="[link.active ? 'btn-dark' : 'btn-outline-secondary', !link.url ? 'disabled' : '']"
                        v-html="link.label"
                    />
                </div>
            </div>

            <!-- In-Portal Interview Request Modal -->
            <el-dialog
                v-model="interviewModalVisible"
                width="520px"
                align-center
                :close-on-click-modal="true"
            >
                <template #header>
                    <div class="d-flex align-items-center gap-2">
                        <span
                            class="d-inline-flex align-items-center justify-content-center rounded-circle text-white"
                            style="width: 34px; height: 34px; background: #0E4D45;"
                        >
                            <i class="fa fa-calendar-check"></i>
                        </span>
                        <span class="fw-bold fs-6" style="color: #0E4D45;">
                            Request Interview Schedule
                        </span>
                    </div>
                </template>

                <div class="py-1">
                    <div class="alert alert-success py-2 px-3 small mb-3">
                        <i class="fa fa-check-circle me-1"></i>
                        Your selection is automatically sent to our Admin team. Choose your preferred interview time below — our Admin will confirm your schedule directly here.
                    </div>

                    <div v-if="schedulableSelections.length > 0" class="p-2 px-3 rounded-3 mb-3 border small" style="background: #F4F9F7;">
                        <div class="text-muted mb-1">Candidates to be scheduled ({{ schedulableSelections.length }}):</div>
                        <div class="d-flex flex-wrap gap-1">
                            <span
                                v-for="s in schedulableSelections"
                                :key="s.id"
                                class="badge bg-white text-dark border"
                            >
                                {{ s.pekerja?.nama }} ({{ s.pekerja?.kode_pekerja || '#' + s.pekerja_id }})
                            </span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Preferred Date *</label>
                            <el-input type="date" v-model="interviewForm.preferred_date" :min="todayStr" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold mb-1">Preferred Time *</label>
                            <el-input type="time" v-model="interviewForm.preferred_time" />
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1">Interview Method *</label>
                            <el-select v-model="interviewForm.interview_method" class="w-100">
                                <el-option label="WhatsApp Video Call" value="whatsapp_video" />
                                <el-option label="Zoom Meeting" value="zoom" />
                                <el-option label="Google Meet" value="google_meet" />
                                <el-option label="In-Person (Agency Office)" value="office" />
                            </el-select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold mb-1">Notes (Optional)</label>
                            <el-input
                                v-model="interviewForm.client_notes"
                                type="textarea"
                                :rows="2"
                                placeholder="e.g. Available after 2 PM Brunei time, or specific questions..."
                            />
                        </div>
                    </div>
                </div>

                <template #footer>
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <button
                            type="button"
                            class="btn btn-link btn-sm text-success text-decoration-none p-0"
                            :disabled="contacting"
                            @click="contactAdmin"
                        >
                            <i class="fab fa-whatsapp me-1"></i> Need help? Chat Admin WA
                        </button>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" @click="interviewModalVisible = false">
                                Continue Browsing
                            </button>
                            <button
                                type="button"
                                class="btn btn-primary btn-sm px-3 fw-semibold"
                                :disabled="submittingInterview"
                                @click="submitInterviewRequest"
                            >
                                <i class="fa fa-paper-plane me-1"></i>
                                {{ submittingInterview ? 'Submitting...' : 'Submit Interview Request' }}
                            </button>
                        </div>
                    </div>
                </template>
            </el-dialog>
        </section>
    </base-layout>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const props = defineProps({
    pekerja: Object,
    countries: Array,
    lowonganList: Array,
    selections: Array,
    account: Object,
    filters: Object,
});

const nowTick = ref(Date.now());
let tickTimer = null;
onMounted(() => {
    tickTimer = setInterval(() => {
        nowTick.value = Date.now();
    }, 60000);
});
onUnmounted(() => {
    if (tickTimer) clearInterval(tickTimer);
});

const countdownText = computed(() => {
    if (!props.account?.expires_at) return '-';
    const diff = new Date(props.account.expires_at).getTime() - nowTick.value;
    if (diff <= 0) return 'Expired';
    const totalMinutes = Math.floor(diff / 60000);
    const days = Math.floor(totalMinutes / (60 * 24));
    const hours = Math.floor((totalMinutes % (60 * 24)) / 60);
    const mins = totalMinutes % 60;
    return `${days}d ${hours}h ${mins}m`;
});

const filterForm = ref({
    search: props.filters?.search || '',
    country_id: props.filters?.country_id ? Number(props.filters.country_id) : '',
    lowongan_id: props.filters?.lowongan_id ? Number(props.filters.lowongan_id) : '',
    agama: props.filters?.agama || '',
    age_range: props.filters?.age_range || '',
    pengalaman: props.filters?.pengalaman || '',
});

const contacting = ref(false);
const interviewModalVisible = ref(false);
const submittingInterview = ref(false);
const lastSelectedWorker = ref(null);
const todayStr = new Date().toISOString().slice(0, 10);
const tomorrowStr = new Date(Date.now() + 86400000).toISOString().slice(0, 10);

const interviewForm = ref({
    preferred_date: tomorrowStr,
    preferred_time: '10:00',
    interview_method: 'whatsapp_video',
    client_notes: '',
});

const selectedIds = computed(() => (props.selections || []).map((s) => s.pekerja_id));
const schedulableSelections = computed(() =>
    (props.selections || []).filter((s) => ['pending', 'interview_requested', 'interview_scheduled'].includes(s.status))
);
const isSelected = (id) => selectedIds.value.includes(id);

const openInterviewModal = (workerObj = null) => {
    lastSelectedWorker.value = workerObj;
    const existingWithPref = (props.selections || []).find((s) => s.preferred_date);
    if (existingWithPref) {
        interviewForm.value.preferred_date = existingWithPref.preferred_date;
        interviewForm.value.preferred_time = existingWithPref.preferred_time || '10:00';
        interviewForm.value.interview_method = existingWithPref.interview_method || 'whatsapp_video';
        interviewForm.value.client_notes = existingWithPref.client_notes || '';
    }
    interviewModalVisible.value = true;
};

const applyFilter = () => {
    const params = Object.fromEntries(
        Object.entries(filterForm.value).filter(([, v]) => v !== '' && v !== null && v !== undefined)
    );
    router.get(route('portal.index'), params, { preserveState: true, replace: true });
};

const resetFilter = () => {
    filterForm.value = { search: '', country_id: '', lowongan_id: '', agama: '', age_range: '', pengalaman: '' };
    applyFilter();
};

const toggleSelection = (pekerjaId, workerObj = null) => {
    const wasSelected = isSelected(pekerjaId);
    router.post(route('portal.pilih.toggle', pekerjaId), {}, {
        preserveScroll: true,
        onSuccess: () => {
            if (!wasSelected && isSelected(pekerjaId)) {
                const found = workerObj || (props.pekerja?.data || []).find((w) => w.id === pekerjaId) || null;
                openInterviewModal(found);
            }
        },
    });
};

const submitInterviewRequest = () => {
    if (!interviewForm.value.preferred_date || !interviewForm.value.preferred_time) {
        ElMessage.warning('Please select your preferred interview date and time.');
        return;
    }
    submittingInterview.value = true;
    router.post(route('portal.request-interview'), interviewForm.value, {
        preserveScroll: true,
        onSuccess: (page) => {
            if (page?.props?.flash?.error) {
                ElMessage.error(page.props.flash.error);
                return;
            }
            interviewModalVisible.value = false;
            ElMessage.success('Interview request submitted! Admin will confirm your schedule shortly.');
        },
        onError: (errs) => {
            const first = Object.values(errs || {})[0] || 'Failed to submit interview request.';
            ElMessage.error(first);
        },
        onFinish: () => {
            submittingInterview.value = false;
        },
    });
};

const contactAdmin = async () => {
    contacting.value = true;
    try {
        const res = await axios.post(route('portal.hubungi-admin'));
        if (res.data?.wa_url) {
            window.open(res.data.wa_url, '_blank');
        }
    } catch (err) {
        ElMessage.error(err?.response?.data?.message || 'Failed to open WhatsApp.');
    } finally {
        contacting.value = false;
    }
};

const formatMethod = (m) => {
    const map = {
        whatsapp_video: 'WhatsApp Video',
        zoom: 'Zoom',
        google_meet: 'Google Meet',
        office: 'Agency Office',
    };
    return map[m] || m;
};

const formatExternalLink = (link) => {
    if (!link) return '#';
    return /^https?:\/\//i.test(link) ? link : 'https://' + link;
};

const logout = () => {
    router.post(route('portal.logout'));
};

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};
</script>
