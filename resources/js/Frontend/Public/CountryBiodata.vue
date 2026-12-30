<template>
    <base-layout title="Worker Biodata Submission Form">
        <section class="py-4" style="background: #F4F9F7; min-height: 85vh;">
            <div class="container">
                <!-- Invalid Link State -->
                <div v-if="invalid" class="row justify-content-center py-5">
                    <div class="col-md-7">
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                            <div class="mb-3 text-danger"><i class="fa fa-link-slash fa-3x"></i></div>
                            <h2 class="h4 fw-bold mb-2" style="color: #0E4D45;">Invalid or Expired Biodata Link</h2>
                            <p class="text-muted mb-0">
                                Please contact the Owner / Admin of Arafaire Employment Agency to obtain an active country biodata link.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submitted Success State -->
                <div v-else-if="submittedResult" class="row justify-content-center py-4">
                    <div class="col-md-8">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
                            <div class="mb-3 text-success"><i class="fa fa-check-circle fa-3x"></i></div>
                            <h2 class="h4 fw-bold mb-2" style="color: #0E4D45;">Biodata Saved Successfully!</h2>
                            <p class="text-muted mb-3">
                                Worker Code: <strong>{{ submittedResult.kode_pekerja }}</strong> • Country: <strong>{{ link.country.name }}</strong>
                            </p>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">
                                <a :href="submittedResult.pdf_url" target="_blank" class="btn btn-danger fw-semibold px-4">
                                    <i class="fa fa-file-pdf me-1"></i> Download CV PDF Again
                                </a>
                                <button type="button" class="btn btn-outline-success fw-semibold px-4" @click="resetFormForNext">
                                    <i class="fa fa-plus me-1"></i> Submit Another Worker
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Multi-Step Wizard -->
                <div v-else>
                    <!-- Locked Country Header -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: #0E4D45; color: #FFFFFF;">
                        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small text-white-50">Arafaire Employment Agency • Official Biodata Form</div>
                                <h1 class="h4 fw-bold mb-0 text-white">
                                    Origin Country: <span style="color: #D4AF37;">{{ link.country.name }} ({{ link.country.code }})</span>
                                </h1>
                            </div>
                            <span class="badge bg-light text-dark px-3 py-2">
                                Step {{ currentStep }} of 7
                            </span>
                        </div>
                    </div>

                    <!-- Stepper Progress -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-3">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <button
                                    v-for="(label, idx) in stepLabels"
                                    :key="idx"
                                    type="button"
                                    class="btn btn-sm flex-grow-1"
                                    :class="currentStep === idx + 1 ? 'btn-success fw-semibold' : (currentStep > idx + 1 ? 'btn-outline-success' : 'btn-outline-secondary')"
                                    @click="currentStep = idx + 1"
                                >
                                    {{ idx + 1 }}. {{ label }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step Form Card -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <input v-model="honeypot" type="text" name="website" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;height:0;width:0;" />

                            <!-- STEP 1 -->
                            <div v-show="currentStep === 1" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">1. Personal Identity</h3></div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Job Position / Category *</label>
                                    <el-select v-model="form.lowongan_id" class="w-100" placeholder="Select position">
                                        <el-option v-for="l in lowonganList" :key="l.id" :label="l.posisi" :value="l.id" />
                                    </el-select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name *</label>
                                    <el-input v-model="form.nama" placeholder="As shown on ID / Passport" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Gender *</label>
                                    <el-select v-model="form.jenis_kelamin" class="w-100">
                                        <el-option label="Female" value="Perempuan" />
                                        <el-option label="Male" value="Laki-Laki" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Place of Birth</label>
                                    <el-input v-model="form.tempat_lahir" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Date of Birth</label>
                                    <el-input v-model="form.tanggal_lahir" type="date" @change="calcAge" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Age (Years)</label>
                                    <el-input v-model="form.umur" type="number" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Religion</label>
                                    <el-select v-model="form.agama" class="w-100" clearable placeholder="Select religion">
                                        <el-option label="Islam" value="Islam" />
                                        <el-option label="Christian" value="Christian" />
                                        <el-option label="Catholic" value="Catholic" />
                                        <el-option label="Hindu" value="Hindu" />
                                        <el-option label="Buddhist" value="Buddhist" />
                                        <el-option label="Other" value="Other" />
                                    </el-select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Height (cm)</label>
                                    <el-input v-model="form.tinggi_badan" type="number" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Weight (kg)</label>
                                    <el-input v-model="form.berat_badan" type="number" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Ethnicity / Tribe</label>
                                    <el-input v-model="form.suku" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Complexion / Skin Tone</label>
                                    <el-select v-model="form.warna_kulit" class="w-100" clearable placeholder="Select complexion">
                                        <el-option label="Fair" value="Fair" />
                                        <el-option label="Tanned" value="Tanned" />
                                        <el-option label="Dark" value="Dark" />
                                    </el-select>
                                </div>
                            </div>

                            <!-- STEP 2 -->
                            <div v-show="currentStep === 2" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">2. Family &amp; Contact Information</h3></div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Marital Status</label>
                                    <el-select v-model="form.status_perkawinan" class="w-100" clearable placeholder="Select status">
                                        <el-option label="Single" value="Single" />
                                        <el-option label="Married" value="Married" />
                                        <el-option label="Widowed" value="Widowed" />
                                        <el-option label="Divorced" value="Divorced" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Spouse Name</label>
                                    <el-input v-model="form.nama_pasangan" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Spouse Age</label>
                                    <el-input v-model="form.umur_pasangan" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Number of Children</label>
                                    <el-input v-model="form.jumlah_anak" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Sons' Ages</label>
                                    <el-input v-model="form.umur_anak_laki" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Daughters' Ages</label>
                                    <el-input v-model="form.umur_anak_perempuan" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Father's Name</label>
                                    <el-input v-model="form.nama_ayah" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Father's Age</label>
                                    <el-input v-model="form.umur_ayah" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Mother's Name</label>
                                    <el-input v-model="form.nama_ibu" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Mother's Age</label>
                                    <el-input v-model="form.umur_ibu" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Birth Order (Child No.)</label>
                                    <el-input v-model="form.anak_ke" />
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Phone / WhatsApp Number</label>
                                    <el-input v-model="form.phone" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Full Address</label>
                                    <el-input v-model="form.alamat" type="textarea" :rows="2" />
                                </div>
                            </div>

                            <!-- STEP 3 -->
                            <div v-show="currentStep === 3" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">3. Education &amp; Language Proficiency</h3></div>
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Last Education</label>
                                    <el-select v-model="form.pendidikan_terakhir" class="w-100" clearable placeholder="Select education">
                                        <el-option label="Elementary School" value="Elementary School" />
                                        <el-option label="Junior High School" value="Junior High School" />
                                        <el-option label="High School / Vocational" value="High School / Vocational" />
                                        <el-option label="Diploma / Bachelor" value="Diploma / Bachelor" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Indonesian (Spoken)</label>
                                    <el-select v-model="form.bahasa_indonesia_cakap" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">English (Spoken)</label>
                                    <el-select v-model="form.bahasa_inggris_cakap" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Mandarin (Spoken)</label>
                                    <el-select v-model="form.bahasa_mandarin_cakap" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Indonesian (Written)</label>
                                    <el-select v-model="form.bahasa_indonesia_tulis" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">English (Written)</label>
                                    <el-select v-model="form.bahasa_inggris_tulis" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Mandarin (Written)</label>
                                    <el-select v-model="form.bahasa_mandarin_tulis" class="w-100">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </div>
                            </div>

                            <!-- STEP 4 -->
                            <div v-show="currentStep === 4" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">4. Work Experience &amp; Readiness</h3></div>
                                <div class="col-md-8">
                                    <label class="form-label fw-semibold">Last Job</label>
                                    <el-input v-model="form.kerja_terakhir" placeholder="e.g. Domestic Helper in Malaysia (2 years)" />
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <el-checkbox v-model="form.medical_check">Medical Check-up Completed</el-checkbox>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Skills (Type directly — shown in PDF)</label>
                                    <el-input
                                        v-model="form.skills"
                                        type="textarea"
                                        :rows="3"
                                        placeholder="Type your skills (press Enter for new line), e.g. Cooking, Housekeeping, Driving, Haircut..."
                                    />
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-semibold mb-0">Work Experience History</label>
                                        <el-button size="small" type="primary" plain @click="addExperience">+ Add Experience</el-button>
                                    </div>
                                    <div v-for="(exp, idx) in form.pengalaman_kerja" :key="idx" class="row g-2 mb-2 p-2 rounded border bg-light">
                                        <div class="col-md-3"><el-input v-model="exp.negara" placeholder="Country" /></div>
                                        <div class="col-md-4"><el-input v-model="exp.posisi" placeholder="Position / Duties" /></div>
                                        <div class="col-md-3"><el-input v-model="exp.tahun" placeholder="Period (2021-2023)" /></div>
                                        <div class="col-md-2">
                                            <el-button type="danger" plain class="w-100" @click="form.pengalaman_kerja.splice(idx, 1)">Remove</el-button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- STEP 5 -->
                            <div v-show="currentStep === 5" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">5. Passport &amp; Salary Expectation</h3></div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Passport Number</label>
                                    <el-input v-model="form.no_paspor" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Place of Issue</label>
                                    <el-input v-model="form.tempat_keluar_paspor" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Date of Issue</label>
                                    <el-input v-model="form.tgl_keluar_paspor" type="date" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Expiry Date</label>
                                    <el-input v-model="form.tgl_expired_paspor" type="date" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Expected Salary</label>
                                    <el-input v-model="form.expected_salary" placeholder="e.g. $450 PER MONTH" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Total Deduction</label>
                                    <el-input v-model="form.total_deduction" placeholder="e.g. $1,200 PER ENTRY" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Salary Notes</label>
                                    <el-input v-model="form.catatan_salary" />
                                </div>
                            </div>

                            <!-- STEP 6 -->
                            <div v-show="currentStep === 6" class="row g-3">
                                <div class="col-12"><h3 class="h5 fw-bold mb-2" style="color: #0E4D45;">6. Upload Photo &amp; Documents</h3></div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Worker Profile Photo (JPG/PNG/WEBP, max 5MB)</label>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="form-control" @change="onFileChange($event, 'foto')" />
                                    <img v-if="previews.foto" :src="previews.foto" class="img-thumbnail mt-2" style="max-height: 160px;" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Passport Photo (Optional, max 5MB)</label>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="form-control" @change="onFileChange($event, 'foto_passport')" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Driving License Photo (Optional, max 5MB)</label>
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="form-control" @change="onFileChange($event, 'foto_sim')" />
                                </div>
                            </div>

                            <!-- STEP 7 -->
                            <div v-show="currentStep === 7">
                                <h3 class="h5 fw-bold mb-3" style="color: #0E4D45;">7. Live CV Preview &amp; Confirmation</h3>
                                <div class="p-4 rounded-3 border bg-light">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3 pb-3 border-bottom">
                                        <div>
                                            <div class="small text-uppercase fw-semibold" style="color: #D4AF37;">Arafaire Employment Agency</div>
                                            <h4 class="fw-bold mb-0" style="color: #0E4D45;">{{ form.nama || 'Candidate Name' }}</h4>
                                            <div class="small text-muted">
                                                Country: {{ link.country.name }} • Position: {{ selectedPosisiName }}
                                            </div>
                                        </div>
                                        <img v-if="previews.foto" :src="previews.foto" class="rounded border" style="height: 90px; width: 75px; object-fit: cover;" />
                                    </div>
                                    <div class="row g-2 small">
                                        <div class="col-md-4"><strong>Gender:</strong> {{ form.jenis_kelamin === 'Perempuan' ? 'Female' : 'Male' }}</div>
                                        <div class="col-md-4"><strong>Birth:</strong> {{ form.tempat_lahir || '-' }}, {{ form.tanggal_lahir || '-' }}</div>
                                        <div class="col-md-4"><strong>Age:</strong> {{ form.umur || '-' }} yrs</div>
                                        <div class="col-md-4"><strong>Religion:</strong> {{ form.agama || '-' }}</div>
                                        <div class="col-md-4"><strong>Education:</strong> {{ form.pendidikan_terakhir || '-' }}</div>
                                        <div class="col-md-4"><strong>Marital Status:</strong> {{ form.status_perkawinan || '-' }}</div>
                                        <div class="col-md-12"><strong>Phone/WA:</strong> {{ form.phone || '-' }} | <strong>Address:</strong> {{ form.alamat || '-' }}</div>
                                        <div class="col-md-12" v-if="form.skills">
                                            <strong>Skills:</strong>
                                            <div style="white-space: pre-line;">{{ form.skills }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    :disabled="currentStep === 1"
                                    @click="currentStep--"
                                >
                                    &larr; Previous
                                </button>

                                <button
                                    v-if="currentStep < 7"
                                    type="button"
                                    class="btn text-white fw-semibold"
                                    style="background: #0E4D45;"
                                    @click="currentStep++"
                                >
                                    Next &rarr;
                                </button>

                                <button
                                    v-else
                                    type="button"
                                    class="btn btn-success fw-semibold px-4"
                                    :disabled="submitting"
                                    @click="submitBiodata"
                                >
                                    <i class="fa fa-paper-plane me-1"></i>
                                    {{ submitting ? 'Saving & Generating PDF...' : 'Save & Download CV PDF' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </base-layout>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import axios from 'axios';
import { ElMessage } from 'element-plus';

const props = defineProps({
    invalid: Boolean,
    link: Object,
    lowonganList: Array,
});

const stepLabels = ['Identity', 'Family', 'Languages', 'Experience', 'Passport & Salary', 'Upload Photo', 'Preview & Submit'];
const currentStep = ref(1);
const submitting = ref(false);
const submittedResult = ref(null);
const honeypot = ref('');

const initialForm = () => ({
    lowongan_id: props.lowonganList?.[0]?.id || '',
    nama: '',
    tempat_lahir: '',
    tanggal_lahir: '',
    umur: '',
    jenis_kelamin: 'Perempuan',
    status_perkawinan: 'Single',
    tinggi_badan: '',
    berat_badan: '',
    jumlah_anak: '',
    umur_anak_laki: '',
    umur_anak_perempuan: '',
    nama_pasangan: '',
    umur_pasangan: '',
    nama_ayah: '',
    umur_ayah: '',
    nama_ibu: '',
    umur_ibu: '',
    anak_ke: '',
    suku: '',
    agama: 'Islam',
    warna_kulit: 'Tanned',
    alamat: '',
    phone: '',
    pendidikan_terakhir: '',
    bahasa_indonesia_tulis: 'GOOD',
    bahasa_indonesia_cakap: 'GOOD',
    bahasa_inggris_tulis: '-',
    bahasa_inggris_cakap: 'FAIR',
    bahasa_mandarin_tulis: '-',
    bahasa_mandarin_cakap: '-',
    kerja_terakhir: '',
    medical_check: false,
    skills: '',
    pengalaman_kerja: [],
    no_paspor: '',
    tempat_keluar_paspor: '',
    tgl_keluar_paspor: '',
    tgl_expired_paspor: '',
    expected_salary: '',
    total_deduction: '',
    catatan_salary: '',
});

const form = ref(initialForm());
const files = ref({ foto: null, foto_passport: null, foto_sim: null });
const previews = ref({ foto: '' });

const draftKey = computed(() => (props.link?.token ? `arafaire_biodata_draft_${props.link.token}` : null));

onMounted(() => {
    if (draftKey.value) {
        try {
            const saved = localStorage.getItem(draftKey.value);
            if (saved) {
                Object.assign(form.value, JSON.parse(saved));
            }
        } catch {}
    }
    const validIds = (props.lowonganList || []).map((l) => l.id);
    if (!validIds.includes(form.value.lowongan_id)) {
        form.value.lowongan_id = props.lowonganList?.[0]?.id || '';
    }
});

watch(form, (val) => {
    if (draftKey.value) {
        try {
            localStorage.setItem(draftKey.value, JSON.stringify(val));
        } catch {}
    }
}, { deep: true });

const selectedPosisiName = computed(() => {
    const found = (props.lowonganList || []).find((l) => l.id === form.value.lowongan_id);
    return found ? found.posisi : '-';
});

const addExperience = () => {
    form.value.pengalaman_kerja.push({ negara: '', posisi: '', tahun: '' });
};

const calcAge = () => {
    if (!form.value.tanggal_lahir) return;
    const birth = new Date(form.value.tanggal_lahir);
    if (Number.isNaN(birth.getTime())) return;
    const diff = Date.now() - birth.getTime();
    const ageDate = new Date(diff);
    form.value.umur = Math.abs(ageDate.getUTCFullYear() - 1970);
};

const onFileChange = (event, field) => {
    const file = event.target.files?.[0];
    if (!file) return;
    files.value[field] = file;
    if (field === 'foto') {
        previews.value.foto = URL.createObjectURL(file);
    }
};

const submitBiodata = async () => {
    if (!form.value.nama || !form.value.lowongan_id) {
        ElMessage.warning('Full Name and Job Position are required in Step 1.');
        currentStep.value = 1;
        return;
    }

    submitting.value = true;
    try {
        const fd = new FormData();
        if (honeypot.value) {
            fd.append('website', honeypot.value);
        }
        Object.entries(form.value).forEach(([key, val]) => {
            if (val === null || val === undefined || val === '') return;
            if (key === 'pengalaman_kerja') {
                val.forEach((item, idx) => {
                    fd.append(`pengalaman_kerja[${idx}][negara]`, item.negara || '');
                    fd.append(`pengalaman_kerja[${idx}][posisi]`, item.posisi || '');
                    fd.append(`pengalaman_kerja[${idx}][tahun]`, item.tahun || '');
                });
            } else if (typeof val === 'boolean') {
                fd.append(key, val ? '1' : '0');
            } else {
                fd.append(key, val);
            }
        });

        Object.entries(files.value).forEach(([key, file]) => {
            if (file) fd.append(key, file);
        });

        const res = await axios.post(route('biodata.public.store', props.link.token), fd, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });

        if (draftKey.value) {
            localStorage.removeItem(draftKey.value);
        }

        submittedResult.value = res.data;
        ElMessage.success('Biodata saved! Downloading CV PDF...');

        if (res.data?.pdf_url) {
            const a = document.createElement('a');
            a.href = res.data.pdf_url;
            a.target = '_blank';
            document.body.appendChild(a);
            a.click();
            a.remove();
        }
    } catch (err) {
        const msg = err?.response?.data?.message || 'Failed to save biodata. Please check your entries.';
        ElMessage.error(msg);
    } finally {
        submitting.value = false;
    }
};

const resetFormForNext = () => {
    form.value = initialForm();
    files.value = { foto: null, foto_passport: null, foto_sim: null };
    previews.value = { foto: '' };
    submittedResult.value = null;
    currentStep.value = 1;
};
</script>
