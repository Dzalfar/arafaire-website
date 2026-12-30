<template>
    <base-layout :title="`Biodata - ${pekerja.nama}`">
        <section class="py-4" style="background: #F4F9F7; min-height: 85vh;">
            <div class="container">
                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <Link :href="route('portal.index')" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-arrow-left me-1"></i> Back to Catalog
                    </Link>
                    <div class="d-flex gap-2 flex-wrap">
                        <a :href="route('portal.pekerja.pdf', pekerja.id)" target="_blank" class="btn btn-danger btn-sm">
                            <i class="fa fa-file-pdf me-1"></i> Download Biodata PDF
                        </a>
                        <button
                            type="button"
                            class="btn btn-sm fw-semibold"
                            :class="isSelected ? 'btn-success' : 'btn-outline-success'"
                            @click="toggleSelection"
                        >
                            <i :class="isSelected ? 'fa fa-check me-1' : 'fa fa-plus me-1'"></i>
                            {{ isSelected ? 'Selected (' + selectionCount + '/4)' : 'Select Candidate (' + selectionCount + '/4)' }}
                        </button>
                        <button
                            v-if="selectionCount > 0"
                            type="button"
                            class="btn btn-warning btn-sm fw-semibold text-dark"
                            @click="openInterviewModal"
                        >
                            <i class="fa fa-calendar-check me-1"></i>
                            Request Interview
                        </button>
                    </div>
                </div>

                <!-- Interview Status Banner if selected -->
                <div v-if="selection" class="alert py-2 px-3 rounded-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2" :class="selection.status === 'interview_scheduled' ? 'alert-primary' : 'alert-info'">
                    <div class="small">
                        <strong>Status:</strong>
                        <span v-if="selection.status === 'pending'"> Selected — Please set your preferred interview time.</span>
                        <span v-else-if="selection.status === 'interview_requested'"> Interview Requested ({{ selection.preferred_date }} {{ selection.preferred_time }} • {{ formatMethod(selection.interview_method) }}) — Waiting for Admin confirmation.</span>
                        <span v-else-if="selection.status === 'interview_scheduled'">
                            Interview Confirmed: <strong>{{ formatDate(selection.scheduled_at) }}</strong> ({{ formatMethod(selection.interview_method) }})
                            <span v-if="selection.interview_link"> • <a :href="formatExternalLink(selection.interview_link)" target="_blank" rel="noopener">Open Meeting Link</a></span>
                        </span>
                        <span v-else-if="selection.status === 'processed'"> Hired / Placed</span>
                    </div>
                    <button
                        v-if="selection.status === 'pending' || selection.status === 'interview_requested'"
                        type="button"
                        class="btn btn-sm btn-primary"
                        @click="openInterviewModal"
                    >
                        Set / Change Time
                    </button>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-4 bg-light p-4 text-center d-flex flex-column align-items-center justify-content-center">
                            <img
                                :src="pekerja.foto || '/images/placeholder.png'"
                                :alt="pekerja.nama"
                                class="rounded-3 shadow-sm mb-3"
                                style="width: 100%; aspect-ratio: 3 / 4; object-fit: cover; object-position: center top;"
                            />
                            <span class="badge bg-success mb-1">Available</span>
                            <div class="small text-muted">{{ pekerja.kode_pekerja || 'ID #' + pekerja.id }}</div>
                        </div>
                        <div class="col-md-8 p-4 p-md-5">
                            <div class="small text-uppercase fw-semibold mb-1" style="color: #D4AF37;">
                                {{ pekerja.country?.name || 'Indonesia' }} • {{ pekerja.lowongan?.posisi || '-' }}
                            </div>
                            <h1 class="h3 fw-bold mb-3" style="color: #0E4D45;">{{ pekerja.nama }}</h1>

                            <div class="row g-3 small">
                                <div class="col-sm-6"><strong>Age:</strong> {{ pekerja.umur_hitung || pekerja.umur || '-' }} yrs</div>
                                <div class="col-sm-6"><strong>Place / Date of Birth:</strong> {{ pekerja.tempat_lahir || '-' }}, {{ pekerja.tanggal_lahir || '-' }}</div>
                                <div class="col-sm-6"><strong>Religion:</strong> {{ pekerja.agama || '-' }}</div>
                                <div class="col-sm-6"><strong>Marital Status:</strong> {{ pekerja.status_perkawinan || '-' }}</div>
                                <div class="col-sm-6"><strong>Height / Weight:</strong> {{ pekerja.tinggi_badan || '-' }} cm / {{ pekerja.berat_badan || '-' }} kg</div>
                                <div class="col-sm-6"><strong>Education:</strong> {{ pekerja.pendidikan_terakhir || '-' }}</div>
                                <div class="col-sm-6"><strong>Last Job:</strong> {{ pekerja.kerja_terakhir || '-' }}</div>
                                <div class="col-sm-6"><strong>Expected Salary:</strong> {{ pekerja.expected_salary || '-' }}</div>
                                <div class="col-12" v-if="pekerja.skills">
                                    <strong>Skills:</strong>
                                    <div class="mt-1" style="white-space: pre-line;">{{ pekerja.skills }}</div>
                                </div>
                                <div class="col-12" v-if="Array.isArray(pekerja.pengalaman_kerja) && pekerja.pengalaman_kerja.length">
                                    <strong>Work Experience:</strong>
                                    <ul class="mb-0 mt-1 ps-3">
                                        <li v-for="(exp, i) in pekerja.pengalaman_kerja" :key="i">
                                            {{ exp.negara_tempat || exp.negara || exp.tempat || '-' }} — {{ exp.posisi_tugas || exp.posisi || exp.pekerjaan || '-' }} ({{ exp.periode || exp.tahun || exp.durasi || '-' }})
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        Your selection is automatically sent to our Admin team. Choose your preferred interview time below.
                    </div>

                    <div class="p-2 px-3 rounded-3 mb-3 border small" style="background: #F4F9F7;">
                        <span class="text-muted">Candidate:</span>
                        <strong class="ms-1" style="color: #0E4D45;">{{ pekerja.nama }}</strong>
                        <span class="text-muted"> ({{ pekerja.kode_pekerja || '#' + pekerja.id }})</span>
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
                                placeholder="e.g. Available after 2 PM Brunei time..."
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
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const props = defineProps({
    pekerja: Object,
    account: Object,
    selectedIds: Array,
    selectionCount: Number,
    selection: Object,
});

const contacting = ref(false);
const interviewModalVisible = ref(false);
const submittingInterview = ref(false);
const todayStr = new Date().toISOString().slice(0, 10);
const tomorrowStr = new Date(Date.now() + 86400000).toISOString().slice(0, 10);

const interviewForm = ref({
    preferred_date: tomorrowStr,
    preferred_time: '10:00',
    interview_method: 'whatsapp_video',
    client_notes: '',
});

const isSelected = computed(() => (props.selectedIds || []).includes(props.pekerja.id));

const openInterviewModal = () => {
    if (props.selection?.preferred_date) {
        interviewForm.value.preferred_date = props.selection.preferred_date;
        interviewForm.value.preferred_time = props.selection.preferred_time || '10:00';
        interviewForm.value.interview_method = props.selection.interview_method || 'whatsapp_video';
        interviewForm.value.client_notes = props.selection.client_notes || '';
    }
    interviewModalVisible.value = true;
};

const toggleSelection = () => {
    const wasSelected = isSelected.value;
    router.post(route('portal.pilih.toggle', props.pekerja.id), {}, {
        preserveScroll: true,
        onSuccess: () => {
            if (!wasSelected && isSelected.value) {
                openInterviewModal();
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
    router.post(route('portal.request-interview'), {
        ...interviewForm.value,
        pekerja_ids: [props.pekerja.id],
    }, {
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

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};

const formatExternalLink = (link) => {
    if (!link) return '#';
    return /^https?:\/\//i.test(link) ? link : 'https://' + link;
};
</script>
