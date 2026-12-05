<template>
    <base-layout title="Client Worker Selections & Interviews">
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span>Worker Selections &amp; Interview Schedules</span>
            </div>

            <div class="block block-rounded mb-3">
                <div class="block-content block-content-full">
                    <form class="row g-2 align-items-end" @submit.prevent="applyFilter">
                        <div class="col-md-5">
                            <label class="form-label mb-1">Search Client / Worker Name / Code</label>
                            <el-input v-model="filterForm.search" placeholder="client-xxxx / worker name..." clearable />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1">Status</label>
                            <el-select v-model="filterForm.status" class="w-100" clearable placeholder="All Statuses">
                                <el-option label="Pending" value="pending" />
                                <el-option label="Interview Requested" value="interview_requested" />
                                <el-option label="Interview Scheduled" value="interview_scheduled" />
                                <el-option label="Processed / Hired" value="processed" />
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
                                    <th>Client Account</th>
                                    <th>Candidate</th>
                                    <th>Interview Schedule</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="selections.data.length === 0">
                                    <td colspan="6" class="text-center text-muted py-4">No worker selections yet.</td>
                                </tr>
                                <tr v-for="sel in selections.data" :key="sel.id">
                                    <td class="small text-nowrap">{{ formatDate(sel.created_at) }}</td>
                                    <td>
                                        <div class="fw-semibold"><code>{{ sel.client_account?.user?.username || '-' }}</code></div>
                                        <div class="small text-muted">{{ sel.client_account?.user?.nama || '-' }}</div>
                                        <div v-if="sel.client_account?.enquiry?.phone" class="small text-muted">
                                            <i class="fab fa-whatsapp text-success me-1"></i>{{ sel.client_account.enquiry.phone }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ sel.pekerja?.nama || '-' }}</div>
                                        <div class="small text-muted">
                                            {{ sel.pekerja?.kode_pekerja || '#' + sel.pekerja_id }} •
                                            {{ sel.pekerja?.country?.name || 'Indonesia' }} •
                                            {{ sel.pekerja?.lowongan?.posisi || '-' }}
                                        </div>
                                    </td>
                                    <td class="small">
                                        <div v-if="sel.scheduled_at" class="fw-semibold text-primary">
                                            <i class="fa fa-calendar-check me-1"></i>Confirmed: {{ formatDate(sel.scheduled_at) }}
                                        </div>
                                        <div v-if="sel.preferred_date" class="text-muted">
                                            Client requested: <strong>{{ sel.preferred_date }} {{ sel.preferred_time || '' }}</strong>
                                        </div>
                                        <div v-if="sel.interview_method" class="mt-1">
                                            <span class="badge bg-light text-dark border">{{ formatMethod(sel.interview_method) }}</span>
                                        </div>
                                        <div v-if="sel.interview_link" class="mt-1">
                                            <a :href="formatExternalLink(sel.interview_link)" target="_blank" rel="noopener">Meeting Link</a>
                                        </div>
                                        <div v-if="sel.client_notes" class="text-muted fst-italic mt-1">
                                            Client note: "{{ sel.client_notes }}"
                                        </div>
                                        <div v-if="!sel.scheduled_at && !sel.preferred_date" class="text-muted">
                                            Not requested yet
                                        </div>
                                    </td>
                                    <td>
                                        <span v-if="sel.status === 'pending'" class="badge bg-warning text-dark">Pending</span>
                                        <span v-else-if="sel.status === 'interview_requested'" class="badge bg-info text-dark">Interview Requested</span>
                                        <span v-else-if="sel.status === 'interview_scheduled'" class="badge bg-primary">Interview Scheduled</span>
                                        <span v-else-if="sel.status === 'processed'" class="badge bg-success">Processed / Placed</span>
                                        <span v-else class="badge bg-secondary">Cancelled</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                            <el-button
                                                v-if="['pending', 'interview_requested', 'interview_scheduled'].includes(sel.status)"
                                                type="primary"
                                                size="small"
                                                @click="openScheduleModal(sel)"
                                            >
                                                <i class="fa fa-calendar-alt me-1"></i>
                                                {{ sel.status === 'interview_scheduled' ? 'Reschedule' : 'Schedule' }}
                                            </el-button>
                                            <a
                                                v-if="sel.client_account?.enquiry?.phone && sel.status !== 'cancelled'"
                                                :href="buildClientWaLink(sel)"
                                                target="_blank"
                                                rel="noopener"
                                                class="btn btn-outline-success btn-sm"
                                                title="Send interview info to Client via WhatsApp"
                                            >
                                                <i class="fab fa-whatsapp"></i>
                                            </a>
                                            <el-button
                                                v-if="['pending', 'interview_requested', 'interview_scheduled'].includes(sel.status)"
                                                type="success"
                                                size="small"
                                                @click="approveSelection(sel)"
                                            >
                                                Hired
                                            </el-button>
                                            <el-button
                                                v-if="['pending', 'interview_requested', 'interview_scheduled', 'processed'].includes(sel.status)"
                                                type="danger"
                                                size="small"
                                                plain
                                                @click="cancelSelection(sel)"
                                            >
                                                {{ sel.status === 'processed' ? 'Cancel & Return' : 'Cancel' }}
                                            </el-button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div v-if="selections.links?.length > 3" class="d-flex justify-content-center mt-3 gap-1 flex-wrap">
                <Link
                    v-for="(link, idx) in selections.links"
                    :key="idx"
                    :href="link.url || '#'"
                    class="btn btn-sm"
                    :class="[link.active ? 'btn-primary' : 'btn-outline-secondary', !link.url ? 'disabled' : '']"
                    v-html="link.label"
                />
            </div>

            <!-- Schedule / Confirm Interview Dialog -->
            <el-dialog
                v-model="scheduleDialogVisible"
                title="Confirm / Schedule Interview"
                width="520px"
                destroy-on-close
            >
                <div v-if="activeSelection" class="mb-3 p-3 rounded border bg-light small">
                    <div><strong>Client:</strong> {{ activeSelection.client_account?.user?.nama || activeSelection.client_account?.user?.username }}</div>
                    <div><strong>Candidate:</strong> {{ activeSelection.pekerja?.nama }} ({{ activeSelection.pekerja?.kode_pekerja || '#' + activeSelection.pekerja_id }})</div>
                    <div v-if="activeSelection.preferred_date" class="mt-1 text-primary">
                        <strong>Client's Preferred Time:</strong> {{ activeSelection.preferred_date }} {{ activeSelection.preferred_time || '' }} ({{ formatMethod(activeSelection.interview_method) }})
                    </div>
                    <div v-if="activeSelection.client_notes" class="mt-1 text-muted fst-italic">
                        Client Note: "{{ activeSelection.client_notes }}"
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Confirmed Date *</label>
                        <el-input type="date" v-model="scheduleForm.scheduled_date" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold mb-1">Confirmed Time *</label>
                        <el-input type="time" v-model="scheduleForm.scheduled_time" />
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Interview Method *</label>
                        <el-select v-model="scheduleForm.interview_method" class="w-100">
                            <el-option label="WhatsApp Video Call" value="whatsapp_video" />
                            <el-option label="Zoom Meeting" value="zoom" />
                            <el-option label="Google Meet" value="google_meet" />
                            <el-option label="In-Person (Agency Office)" value="office" />
                        </el-select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Meeting Link / Location (Optional)</label>
                        <el-input
                            v-model="scheduleForm.interview_link"
                            placeholder="https://meet.google.com/... or https://zoom.us/j/..."
                        />
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Notes for Client (Optional)</label>
                        <el-input
                            v-model="scheduleForm.admin_notes"
                            type="textarea"
                            :rows="2"
                            placeholder="e.g. Please join 5 minutes early..."
                        />
                    </div>
                </div>

                <template #footer>
                    <el-button @click="scheduleDialogVisible = false">Cancel</el-button>
                    <el-button type="primary" :loading="scheduling" @click="submitSchedule">
                        <i class="fa fa-check me-1"></i> Confirm Schedule
                    </el-button>
                </template>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';

const props = defineProps({
    selections: Object,
    filters: Object,
});

const filterForm = ref({
    search: props.filters?.search || '',
    status: props.filters?.status || '',
});

const scheduleDialogVisible = ref(false);
const scheduling = ref(false);
const activeSelection = ref(null);
const scheduleForm = ref({
    scheduled_date: '',
    scheduled_time: '10:00',
    interview_method: 'whatsapp_video',
    interview_link: '',
    admin_notes: '',
});

const applyFilter = () => {
    router.get(route('admin.selections.index'), filterForm.value, { preserveState: true });
};

const resetFilter = () => {
    filterForm.value = { search: '', status: '' };
    applyFilter();
};

const openScheduleModal = (sel) => {
    activeSelection.value = sel;
    let defaultDate = sel.preferred_date || new Date(Date.now() + 86400000).toISOString().slice(0, 10);
    let defaultTime = sel.preferred_time || '10:00';
    if (sel.scheduled_at) {
        const dt = new Date(sel.scheduled_at);
        if (!isNaN(dt.getTime())) {
            defaultDate = dt.toISOString().slice(0, 10);
            defaultTime = dt.toTimeString().slice(0, 5);
        }
    }
    scheduleForm.value = {
        scheduled_date: defaultDate,
        scheduled_time: defaultTime,
        interview_method: sel.interview_method || 'whatsapp_video',
        interview_link: sel.interview_link || '',
        admin_notes: sel.admin_notes || '',
    };
    scheduleDialogVisible.value = true;
};

const submitSchedule = () => {
    if (!activeSelection.value) return;
    if (!scheduleForm.value.scheduled_date || !scheduleForm.value.scheduled_time) {
        ElMessage.warning('Please set both date and time.');
        return;
    }
    scheduling.value = true;
    router.post(route('admin.selections.schedule', activeSelection.value.id), scheduleForm.value, {
        preserveScroll: true,
        onSuccess: () => {
            scheduleDialogVisible.value = false;
            ElMessage.success('Interview schedule confirmed! Client can now see it in their Portal.');
        },
        onError: (errs) => {
            ElMessage.error(Object.values(errs || {})[0] || 'Failed to save schedule.');
        },
        onFinish: () => {
            scheduling.value = false;
        },
    });
};

const approveSelection = (sel) => {
    ElMessageBox.confirm(
        `Process candidate "${sel.pekerja?.nama}" for client "${sel.client_account?.user?.username}"? The worker status will become Placed and the client account marked as Hired.`,
        'Process Worker Selection',
        { type: 'success', confirmButtonText: 'Yes, Process / Hired', cancelButtonText: 'Cancel' }
    ).then(() => {
        router.post(route('admin.selections.approve', sel.id), {}, {
            onSuccess: (page) => {
                if (page?.props?.flash?.error) {
                    ElMessage.error(page.props.flash.error);
                    return;
                }
                if (page?.props?.flash?.info) {
                    ElMessage.info(page.props.flash.info);
                    return;
                }
                ElMessage.success(page?.props?.flash?.success || 'Worker selection processed.');
            },
        });
    }).catch(() => {});
};

const cancelSelection = (sel) => {
    const isProcessed = sel.status === 'processed';
    const msg = isProcessed
        ? `Cancel placement for "${sel.pekerja?.nama}"? The candidate will automatically become Available again and reappear in the Client Portal & biodata catalog.`
        : `Cancel selection for "${sel.pekerja?.nama}"? The candidate will remain Available in the Client Portal.`;

    ElMessageBox.confirm(msg, isProcessed ? 'Cancel Placement & Return Candidate' : 'Cancel Selection', {
        type: 'warning',
        confirmButtonText: isProcessed ? 'Yes, Cancel & Return to Available' : 'Yes, Cancel',
        cancelButtonText: 'Back',
    })
        .then(() => {
            router.post(route('admin.selections.cancel', sel.id), {}, {
                onSuccess: () => ElMessage.success(
                    isProcessed
                        ? 'Placement cancelled! Candidate is now Available again in the Client Portal.'
                        : 'Selection cancelled.'
                ),
            });
        }).catch(() => {});
};

const buildClientWaLink = (sel) => {
    let phone = String(sel.client_account?.enquiry?.phone || '').replace(/[^0-9]/g, '');
    if (phone.startsWith('0')) phone = '62' + phone.slice(1);
    const clientName = sel.client_account?.user?.nama || sel.client_account?.user?.username || 'Client';
    const workerName = `${sel.pekerja?.nama || 'Candidate'} (${sel.pekerja?.kode_pekerja || '#' + sel.pekerja_id})`;
    const timeText = sel.scheduled_at
        ? formatDate(sel.scheduled_at)
        : (sel.preferred_date ? `${sel.preferred_date} ${sel.preferred_time || ''}` : 'to be confirmed');
    const methodText = sel.interview_method ? formatMethod(sel.interview_method) : 'WhatsApp Video';
    const linkPart = sel.interview_link ? `\nMeeting Link: ${sel.interview_link}` : '';
    const msg = `Hello ${clientName}, this is Arafaire Employment Agency.\n\nYour interview schedule for ${workerName} is confirmed:\nDate & Time: ${timeText}\nMethod: ${methodText}${linkPart}\n\nPlease let us know if you need any adjustments. Thank you!`;
    return `https://wa.me/${phone}?text=${encodeURIComponent(msg)}`;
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

const formatDate = (val) => {
    if (!val) return '-';
    return new Date(val).toLocaleString('en-GB', { dateStyle: 'medium', timeStyle: 'short' });
};
</script>
