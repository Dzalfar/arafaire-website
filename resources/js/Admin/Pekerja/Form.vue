<template>
    <base-layout>
        <div class="content">
            <el-form label-position="top" @submit.prevent="submitForm(false)">
                <div class="content-heading d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="h4 mb-0 fw-bold">{{ editMode ? 'Edit Candidate Biodata' : 'Candidate Biodata Form' }}</h3>
                        <small class="text-muted">This data will appear in the User Web catalog by Job category and generate the Biodata PDF</small>
                    </div>
                    <div class="d-flex gap-2 mt-2 mt-md-0">
                        <Link :href="route('admin.pekerja.index')" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </Link>
                        <el-button type="primary" @click="submitForm(false)" :loading="loading">
                            <i class="fa fa-save me-1"></i> Save Biodata
                        </el-button>
                        <el-button type="danger" @click="submitForm(true)" :loading="loading">
                            <i class="fa fa-file-pdf me-1"></i> Save &amp; Open PDF
                        </el-button>
                    </div>
                </div>

                <div v-if="errors?.error" class="alert alert-danger mb-3">
                    <i class="fa fa-exclamation-triangle me-2"></i>{{ errors.error }}
                </div>

                <!-- 1. JOB CATEGORY, PHOTO & REGISTRATION STATUS -->
                <div class="block rounded bordered mb-4">
                    <div class="block-header bg-dark text-white py-2 px-4">
                        <h5 class="block-title text-white mb-0">1. JOB CATEGORY, PHOTO &amp; REGISTRATION STATUS</h5>
                    </div>
                    <div class="block-content p-4">
                        <el-row :gutter="20">
                            <el-col :md="6">
                                <el-form-item label="Job Category" :error="errors?.lowongan_id" required>
                                    <el-select v-model="form.lowongan_id" placeholder="Select Job (e.g. ART, Waiters)" class="w-100" size="large">
                                        <el-option
                                            v-for="job in lowonganList"
                                            :key="job.id"
                                            :label="job.status === 'tutup' ? `${job.posisi} (Hidden on Web)` : job.posisi"
                                            :value="job.id"
                                        />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Biodata Code">
                                    <el-input v-model="form.kode_pekerja" placeholder="ARF-001" size="large" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5" v-if="canManageBruneiFields">
                                <el-form-item label="Availability Status">
                                    <el-select v-model="form.status" class="w-100" size="large">
                                        <el-option label="Available (Shown on Web)" value="tersedia" />
                                        <el-option label="In Process / Booked" value="dipesan" />
                                        <el-option label="Accepted by Employer" value="diterima" />
                                        <el-option label="Inactive" value="nonaktif" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Entry Date" :error="errors?.tanggal_masuk" required>
                                    <el-input type="date" v-model="form.tanggal_masuk" size="large" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5" v-if="canManageBruneiFields && form.status === 'diterima'">
                                <el-form-item label="Date Accepted by Employer">
                                    <el-input type="date" v-model="form.tanggal_diterima" size="large" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="20" class="mt-2">
                            <el-col :md="8">
                                <el-form-item label="Main Photograph (Shown on Web & PDF)" :error="errors?.foto">
                                    <input type="file" class="form-control" accept="image/*" @change="onFotoChange" />
                                    <small class="text-muted d-block mt-1">Format JPG/PNG/WEBP, max 5 MB.</small>
                                    <div v-if="fotoPreview" class="mt-2">
                                        <img :src="fotoPreview" style="height: 120px; border-radius: 6px; border: 1px solid #ccc; object-fit: cover;" />
                                    </div>
                                </el-form-item>
                            </el-col>
                            <el-col :md="8" v-if="canManageBruneiFields && form.status === 'diterima'">
                                <el-form-item label="Employer Name">
                                    <el-input v-model="form.nama_majikan" placeholder="Enter employer name..." />
                                </el-form-item>
                            </el-col>
                        </el-row>
                    </div>
                </div>

                <!-- 2. PERSONAL PARTICULARS -->
                <div class="block rounded bordered mb-4">
                    <div class="block-header text-white py-2 px-4" style="background-color: #b01818;">
                        <h5 class="block-title text-white mb-0">2. PERSONAL PARTICULARS</h5>
                    </div>
                    <div class="block-content p-4">
                        <el-row :gutter="20">
                            <el-col :md="8">
                                <el-form-item label="Full Name" :error="errors?.nama" required>
                                    <el-input v-model="form.nama" placeholder="e.g. Siti Aminah" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="6">
                                <el-form-item label="Birth Place" :error="errors?.tempat_lahir" required>
                                    <el-input v-model="form.tempat_lahir" placeholder="e.g. Jakarta / Pemalang" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Date of Birth (D.O.B)" :error="errors?.tanggal_lahir" required>
                                    <el-input type="date" v-model="form.tanggal_lahir" @change="calcAge" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Age (Years Old)">
                                    <el-input type="number" v-model="form.umur" placeholder="e.g. 24" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="20">
                            <el-col :md="5">
                                <el-form-item label="Marital Status">
                                    <el-select v-model="form.status_perkawinan" class="w-100">
                                        <el-option label="Single" value="Single" />
                                        <el-option label="Married" value="Married" />
                                        <el-option label="Divorced" value="Divorced" />
                                        <el-option label="Widowed" value="Widowed" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Gender">
                                    <el-select v-model="form.jenis_kelamin" class="w-100">
                                        <el-option label="Female" value="Perempuan" />
                                        <el-option label="Male" value="Laki-Laki" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Height (cm)">
                                    <el-input type="number" v-model="form.tinggi_badan" placeholder="167" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Weight (kg)">
                                    <el-input type="number" v-model="form.berat_badan" placeholder="63" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="6">
                                <el-form-item label="Medical Status (PDF Checklist)">
                                    <el-checkbox v-model="form.medical_check" label="Passed Medical Check (✓ in PDF)" border class="w-100" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="20">
                            <el-col :md="6">
                                <el-form-item label="Race / Ethnicity">
                                    <el-input v-model="form.suku" placeholder="e.g. Javanese, Sundanese" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="6">
                                <el-form-item label="Religion">
                                    <el-select v-model="form.agama" class="w-100">
                                        <el-option label="Islam" value="Islam" />
                                        <el-option label="Christian" value="Kristen" />
                                        <el-option label="Catholic" value="Katolik" />
                                        <el-option label="Hindu" value="Hindu" />
                                        <el-option label="Buddhist" value="Buddha" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="6">
                                <el-form-item label="Nationality">
                                    <el-input v-model="form.warganegara" placeholder="Indonesia" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="6">
                                <el-form-item label="Last Job">
                                    <el-input v-model="form.kerja_terakhir" placeholder="e.g. Driver, Maid, Waiter" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <hr />

                        <!-- Family & Siblings Details -->
                        <el-row :gutter="20">
                            <el-col :md="4">
                                <el-form-item label="Number of Children">
                                    <el-input v-model="form.jumlah_anak" placeholder="e.g. 2 / -" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Children's Age (Boys)">
                                    <el-input v-model="form.umur_anak_laki" placeholder="e.g. 5 yrs / -" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Children's Age (Girls)">
                                    <el-input v-model="form.umur_anak_perempuan" placeholder="e.g. 3 yrs / -" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Siblings Age (Boys)">
                                    <el-input v-model="form.umur_saudara_laki" placeholder="e.g. 20 yrs / -" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Siblings Age (Girls)">
                                    <el-input v-model="form.umur_saudara_perempuan" placeholder="e.g. 18 yrs / -" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Position in Family (Child No.)">
                                    <el-input v-model="form.anak_ke" placeholder="e.g. 1" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="20">
                            <el-col :md="5">
                                <el-form-item label="Spouse Name (Husband / Wife)">
                                    <el-input v-model="form.nama_pasangan" placeholder="e.g. John Doe" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="3">
                                <el-form-item label="Spouse Age (YO)">
                                    <el-input v-model="form.umur_pasangan" placeholder="23" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Father's Name">
                                    <el-input v-model="form.nama_ayah" placeholder="e.g. Ahmad" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="3">
                                <el-form-item label="Father Age (YO)">
                                    <el-input v-model="form.umur_ayah" placeholder="55" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Mother's Name">
                                    <el-input v-model="form.nama_ibu" placeholder="e.g. Siti" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="3">
                                <el-form-item label="Mother Age (YO)">
                                    <el-input v-model="form.umur_ibu" placeholder="50" />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-row :gutter="20">
                            <el-col :md="16">
                                <el-form-item label="Home Address (Next-of-Kin)" :error="errors?.alamat" required>
                                    <el-input v-model="form.alamat" placeholder="Enter complete home address..." />
                                </el-form-item>
                            </el-col>
                            <el-col :md="8">
                                <el-form-item label="Phone / Tel. No." :error="errors?.phone">
                                    <el-input v-model="form.phone" maxlength="150" show-word-limit placeholder="e.g. 0812-3456-7890" />
                                </el-form-item>
                            </el-col>
                        </el-row>
                    </div>
                </div>

                <!-- 3. AGENCY USE & LANGUAGE PROFICIENCY -->
                <div class="block rounded bordered mb-4">
                    <div class="block-header text-white py-2 px-4" style="background-color: #114455;">
                        <h5 class="block-title text-white mb-0">3. AGENCY USE (PASSPORT, EDUCATION, LANGUAGE &amp; COMPLEXION)</h5>
                    </div>
                    <div class="block-content p-4">
                        <el-row :gutter="20">
                            <el-col :md="5">
                                <el-form-item label="Passport No.">
                                    <el-input v-model="form.no_paspor" placeholder="Passport Number" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Issue Date">
                                    <el-input type="date" v-model="form.tgl_keluar_paspor" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Issued At">
                                    <el-input v-model="form.tempat_keluar_paspor" placeholder="e.g. Bandung / Jakarta" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="5">
                                <el-form-item label="Expiry Date">
                                    <el-input type="date" v-model="form.tgl_expired_paspor" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Education Level">
                                    <el-select v-model="form.pendidikan_terakhir" class="w-100" allow-create filterable>
                                        <el-option label="Elementary (SD)" value="SD" />
                                        <el-option label="Junior High (SMP)" value="SMP" />
                                        <el-option label="Senior High (SMA)" value="SMA" />
                                        <el-option label="Vocational High (SMK)" value="SMK" />
                                        <el-option label="Diploma / Bachelor (D3/S1)" value="S1" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <hr />

                        <!-- Language Proficiency -->
                        <h6 class="fw-bold mb-3">Language Proficiency (Written &amp; Spoken)</h6>
                        <el-row :gutter="20">
                            <el-col :md="4">
                                <el-form-item label="Indonesian (Written)">
                                    <el-select v-model="form.bahasa_indonesia_tulis" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Indonesian (Spoken)">
                                    <el-select v-model="form.bahasa_indonesia_cakap" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="English (Written)">
                                    <el-select v-model="form.bahasa_inggris_tulis" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="English (Spoken)">
                                    <el-select v-model="form.bahasa_inggris_cakap" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Mandarin (Written)">
                                    <el-select v-model="form.bahasa_mandarin_tulis" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Mandarin (Spoken)">
                                    <el-select v-model="form.bahasa_mandarin_cakap" class="w-100" placeholder="Select">
                                        <el-option label="GOOD" value="GOOD" />
                                        <el-option label="FAIR" value="FAIR" />
                                        <el-option label="BASIC" value="BASIC" />
                                        <el-option label="NONE (-)" value="-" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <hr />

                        <!-- Complexion & Work Preferences -->
                        <el-row :gutter="20">
                            <el-col :md="8">
                                <el-form-item label="Complexion (PDF Checklist)">
                                    <el-radio-group v-model="form.warna_kulit">
                                        <el-radio label="Dark" border>Dark</el-radio>
                                        <el-radio label="Tanned" border>Tanned</el-radio>
                                        <el-radio label="Fair" border>Fair</el-radio>
                                    </el-radio-group>
                                </el-form-item>
                            </el-col>
                            <el-col :md="16">
                                <el-form-item>
                                    <template #label>
                                        <div class="d-flex justify-content-between align-items-center w-100 gap-2">
                                            <span>Work Preferences (Shown with &#10003; in PDF)</span>
                                            <el-button v-if="canManageBruneiFields" type="primary" size="small" plain @click="openPrefManager">
                                                <i class="fa fa-sliders me-1"></i> Manage Options
                                            </el-button>
                                        </div>
                                    </template>

                                    <el-checkbox-group v-model="form.work_preferences" class="w-100">
                                        <el-checkbox
                                            v-for="opt in workPrefOptions"
                                            :key="opt.id"
                                            :label="opt.name"
                                            border
                                            class="mb-2"
                                        >
                                            {{ opt.name }}
                                        </el-checkbox>
                                    </el-checkbox-group>

                                    <div v-if="canManageBruneiFields" class="d-flex gap-2 mt-2 w-100" style="max-width: 440px;">
                                        <el-input
                                            v-model="quickNewPref"
                                            size="small"
                                            placeholder="Add new work preference (e.g. Gardener, Caregiver)..."
                                            @keyup.enter.prevent="addQuickPref"
                                        />
                                        <el-button
                                            type="success"
                                            size="small"
                                            plain
                                            :loading="prefSaving"
                                            @click="addQuickPref"
                                        >
                                            <i class="fa fa-plus me-1"></i> Add
                                        </el-button>
                                    </div>
                                </el-form-item>

                                <el-form-item label="Additional Skills (Type directly — shown in PDF)" :error="errors.skills">
                                    <el-input
                                        v-model="form.skills"
                                        type="textarea"
                                        :rows="3"
                                        placeholder="Type candidate skills (press Enter for new line), e.g. Haircut, Cooking, Elderly Care..."
                                    />
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <hr />

                        <!-- Work Experience (Shown in PDF Biodata) -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0">
                                    Work Experience <span class="text-muted fw-normal">(Shown in PDF Biodata)</span>
                                </label>
                                <el-button type="primary" size="small" plain @click="addPengalaman">
                                    <i class="fa fa-plus me-1"></i> Add Experience
                                </el-button>
                            </div>
                            <div v-if="form.pengalaman_kerja.length === 0" class="text-muted small border rounded p-3 bg-light">
                                No work experience added yet. Click <strong>+ Add Experience</strong> to add work history.
                            </div>
                            <div v-for="(exp, idx) in form.pengalaman_kerja" :key="idx" class="border rounded p-3 mb-2 bg-light">
                                <el-row :gutter="12" align="middle">
                                    <el-col :md="8">
                                        <el-form-item :label="`Country / Workplace #${idx + 1}`" class="mb-2 mb-md-0">
                                            <el-input v-model="exp.negara_tempat" placeholder="e.g. Malaysia / Household" />
                                        </el-form-item>
                                    </el-col>
                                    <el-col :md="6">
                                        <el-form-item label="Period / Duration" class="mb-2 mb-md-0">
                                            <el-input v-model="exp.periode" placeholder="e.g. 2021 - 2023 (2 Years)" />
                                        </el-form-item>
                                    </el-col>
                                    <el-col :md="8">
                                        <el-form-item label="Position / Duties" class="mb-2 mb-md-0">
                                            <el-input v-model="exp.posisi_tugas" placeholder="e.g. Elderly Care & Cooking" />
                                        </el-form-item>
                                    </el-col>
                                    <el-col :md="2" class="text-end">
                                        <el-button type="danger" size="small" plain @click="removePengalaman(idx)">
                                            <i class="fa fa-trash"></i>
                                        </el-button>
                                    </el-col>
                                </el-row>
                            </div>
                        </div>

                        <hr />

                        <!-- Driving License & Internal Admin Documents (SIM & Passport Photo) -->
                        <el-row :gutter="20">
                            <el-col :md="8">
                                <el-form-item label="Driving License / SIM (Shown with ✓ in PDF)">
                                    <el-checkbox-group v-model="form.sim">
                                        <el-checkbox label="SIM A" border class="mb-2" />
                                        <el-checkbox label="SIM B1" border class="mb-2" />
                                        <el-checkbox label="SIM B2" border class="mb-2" />
                                        <el-checkbox label="SIM C" border class="mb-2" />
                                        <el-checkbox label="SIM Internasional" border class="mb-2">International License</el-checkbox>
                                    </el-checkbox-group>
                                </el-form-item>
                            </el-col>
                            <el-col :md="8">
                                <el-form-item label="Upload Driving License Photo (Admin Only)" :error="errors?.foto_sim">
                                    <input type="file" class="form-control" accept="image/*" @change="onFotoSimChange" />
                                    <small class="text-muted d-block mt-1">Not shown in PDF, stored privately in Admin Web.</small>
                                    <div v-if="fotoSimPreview" class="mt-2">
                                        <img :src="fotoSimPreview" style="height: 110px; border-radius: 6px; border: 1px solid #ccc; object-fit: cover;" />
                                    </div>
                                </el-form-item>
                            </el-col>
                            <el-col :md="8">
                                <el-form-item label="Upload Passport Photo (Admin Only)" :error="errors?.foto_passport">
                                    <input type="file" class="form-control" accept="image/*" @change="onFotoPassportChange" />
                                    <small class="text-muted d-block mt-1">Not shown in PDF, stored privately in Admin Web.</small>
                                    <div v-if="fotoPassportPreview" class="mt-2">
                                        <img :src="fotoPassportPreview" style="height: 110px; border-radius: 6px; border: 1px solid #ccc; object-fit: cover;" />
                                    </div>
                                </el-form-item>
                            </el-col>
                        </el-row>
                    </div>
                </div>

                <!-- 4. EXPECTED SALARY & TOTAL DEDUCTION -->
                <div class="block rounded bordered mb-4">
                    <div class="block-header text-white py-2 px-4" style="background-color: #5b9398;">
                        <h5 class="block-title text-white mb-0">4. EXPECTED SALARY &amp; TOTAL DEDUCTION (SHOWN IN PDF BIODATA)</h5>
                    </div>
                    <div class="block-content p-4">
                        <el-row :gutter="20">
                            <el-col :md="8">
                                <el-form-item label="Expected Salary">
                                    <el-input v-model="form.expected_salary" placeholder="$450 PER MONTH" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="8">
                                <el-form-item label="Total Deduction">
                                    <el-input v-model="form.total_deduction" placeholder="$1,200 PER ENTRY" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="8">
                                <el-form-item label="Internal Admin Notes (Optional)">
                                    <el-input v-model="form.catatan_admin" placeholder="Admin internal notes..." />
                                </el-form-item>
                            </el-col>
                        </el-row>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mb-5">
                    <el-button type="primary" size="large" @click="submitForm(false)" :loading="loading">
                        <i class="fa fa-save me-2"></i> Save Biodata
                    </el-button>
                    <el-button type="danger" size="large" @click="submitForm(true)" :loading="loading">
                        <i class="fa fa-file-pdf me-2"></i> Save &amp; Open PDF
                    </el-button>
                </div>
            </el-form>

            <!-- Dialog: Manage Master Work Preferences (Add / Edit / Delete) -->
            <el-dialog
                v-model="prefDialogVisible"
                title="Manage Work Preferences"
                width="540px"
                destroy-on-close
            >
                <p class="text-muted small mb-3">
                    Add, rename, or remove Work Preference options. Changes apply to all worker forms and PDF biodata.
                </p>

                <div class="d-flex gap-2 mb-3">
                    <el-input
                        v-model="dialogNewPref"
                        placeholder="Enter new work preference name..."
                        @keyup.enter.prevent="addDialogPref"
                    />
                    <el-button type="primary" :loading="prefSaving" @click="addDialogPref">
                        <i class="fa fa-plus me-1"></i> Add
                    </el-button>
                </div>

                <div v-if="workPrefOptions.length === 0" class="text-center text-muted py-3 border rounded bg-light">
                    No work preferences yet.
                </div>

                <div v-else class="border rounded divide-y" style="max-height: 320px; overflow-y: auto;">
                    <div
                        v-for="opt in workPrefOptions"
                        :key="opt.id"
                        class="d-flex align-items-center justify-content-between gap-2 px-3 py-2 border-bottom"
                    >
                        <template v-if="editingPrefId === opt.id">
                            <el-input
                                v-model="editingPrefName"
                                size="small"
                                class="flex-grow-1"
                                @keyup.enter.prevent="saveEditPref(opt)"
                            />
                            <el-button type="success" size="small" :loading="prefSaving" @click="saveEditPref(opt)">
                                <i class="fa fa-check"></i>
                            </el-button>
                            <el-button size="small" @click="cancelEditPref">
                                <i class="fa fa-times"></i>
                            </el-button>
                        </template>
                        <template v-else>
                            <span class="fw-medium">{{ opt.name }}</span>
                            <div class="d-flex gap-1">
                                <el-button type="primary" size="small" plain @click="startEditPref(opt)">
                                    <i class="fa fa-pen"></i>
                                </el-button>
                                <el-button type="danger" size="small" plain :loading="prefSaving" @click="deletePref(opt)">
                                    <i class="fa fa-trash"></i>
                                </el-button>
                            </div>
                        </template>
                    </div>
                </div>

                <template #footer>
                    <el-button @click="prefDialogVisible = false">Close</el-button>
                </template>
            </el-dialog>
        </div>
    </base-layout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';
import axios from 'axios';

const page = usePage();
const canManageBruneiFields = computed(() => ['owner', 'admin_brunei'].includes(page.props.user?.level));

const props = defineProps({
    editMode: {
        type: Boolean,
        default: false
    },
    value: {
        type: Object,
        default: null
    },
    lowonganList: {
        type: Array,
        default: () => []
    },
    defaultKode: {
        type: String,
        default: 'ARF-001'
    },
    workPreferenceOptions: {
        type: Array,
        default: () => []
    },
    errors: {
        type: Object,
        default: () => ({})
    }
});

const loading = ref(false);
const fotoPreview = ref(null);
const fotoSimPreview = ref(null);
const fotoPassportPreview = ref(null);

const workPrefOptions = ref([...(props.workPreferenceOptions || [])]);
const quickNewPref = ref('');
const prefDialogVisible = ref(false);
const dialogNewPref = ref('');
const prefSaving = ref(false);
const editingPrefId = ref(null);
const editingPrefName = ref('');

const form = ref({
    lowongan_id: props.lowonganList[0]?.id || '',
    kode_pekerja: props.defaultKode,
    nama: '',
    tempat_lahir: '',
    tanggal_lahir: '',
    umur: '',
    jenis_kelamin: 'Perempuan',
    status_perkawinan: 'Married',
    tinggi_badan: '',
    berat_badan: '',
    jumlah_anak: '-',
    umur_anak_laki: '-',
    umur_anak_perempuan: '-',
    umur_saudara_laki: '-',
    umur_saudara_perempuan: '-',
    anak_ke: '1',
    suku: 'Sunda',
    agama: 'Islam',
    warganegara: 'Indonesia',
    nama_pasangan: '',
    umur_pasangan: '',
    nama_ayah: '',
    umur_ayah: '',
    nama_ibu: '',
    umur_ibu: '',
    alamat: '',
    phone: '',
    kerja_terakhir: '',
    medical_check: true,
    no_paspor: '',
    tgl_keluar_paspor: '',
    tempat_keluar_paspor: '',
    tgl_expired_paspor: '',
    pendidikan_terakhir: 'SMK',
    bahasa_indonesia_tulis: 'GOOD',
    bahasa_indonesia_cakap: 'GOOD',
    bahasa_inggris_tulis: '-',
    bahasa_inggris_cakap: '-',
    bahasa_mandarin_tulis: '-',
    bahasa_mandarin_cakap: '-',
    warna_kulit: 'Tanned',
    work_preferences: (props.workPreferenceOptions || []).some(o => o.name === 'General Housework')
        ? ['General Housework']
        : [],
    skills: '',
    sim: [],
    pengalaman_kerja: [],
    expected_salary: '$450 PER MONTH',
    total_deduction: '$1,200 PER ENTRY',
    catatan_salary: '',
    foto: null,
    foto_sim: null,
    foto_passport: null,
    status: 'tersedia',
    tanggal_masuk: new Date().toISOString().substr(0, 10),
    tanggal_diterima: '',
    nama_majikan: '',
    catatan_admin: '',
    direct_pdf: 0,
});

onMounted(() => {
    if (props.editMode && props.value) {
        Object.keys(form.value).forEach(k => {
            if (props.value[k] !== undefined && props.value[k] !== null && !['foto', 'foto_sim', 'foto_passport'].includes(k)) {
                form.value[k] = props.value[k];
            }
        });
        if (!Array.isArray(form.value.work_preferences)) {
            form.value.work_preferences = [];
        }
        if (!Array.isArray(form.value.sim)) {
            form.value.sim = [];
        }
        if (!Array.isArray(form.value.pengalaman_kerja)) {
            form.value.pengalaman_kerja = [];
        } else {
            form.value.pengalaman_kerja = form.value.pengalaman_kerja.map(item => ({
                negara_tempat: item?.negara_tempat || item?.negara || '',
                periode: item?.periode || item?.tahun || '',
                posisi_tugas: item?.posisi_tugas || item?.posisi || '',
            }));
        }
        if (props.value.foto) {
            fotoPreview.value = props.value.foto;
        }
        if (props.value.foto_sim_url || props.value.foto_sim) {
            fotoSimPreview.value = props.value.foto_sim_url || props.value.foto_sim;
        }
        if (props.value.foto_passport_url || props.value.foto_passport) {
            fotoPassportPreview.value = props.value.foto_passport_url || props.value.foto_passport;
        }
    }
});

const calcAge = () => {
    if (form.value.tanggal_lahir) {
        const birth = new Date(form.value.tanggal_lahir);
        const diff = Date.now() - birth.getTime();
        const ageDate = new Date(diff);
        form.value.umur = Math.abs(ageDate.getUTCFullYear() - 1970);
    }
};

const addPengalaman = () => {
    form.value.pengalaman_kerja.push({
        negara_tempat: '',
        periode: '',
        posisi_tugas: '',
    });
};

const removePengalaman = (idx) => {
    form.value.pengalaman_kerja.splice(idx, 1);
};

// Dynamic Work Preferences Master CRUD
const openPrefManager = () => {
    editingPrefId.value = null;
    editingPrefName.value = '';
    dialogNewPref.value = '';
    prefDialogVisible.value = true;
};

const createWorkPref = async (rawName, autoCheck = false) => {
    const name = (rawName || '').trim();
    if (!name) {
        ElMessage.warning('Please enter a work preference name.');
        return false;
    }
    prefSaving.value = true;
    try {
        const res = await axios.post(route('admin.work-preferences.store'), { name });
        workPrefOptions.value = res.data.list || [];
        if (autoCheck && res.data.item?.name && !form.value.work_preferences.includes(res.data.item.name)) {
            form.value.work_preferences.push(res.data.item.name);
        }
        ElMessage.success(`"${res.data.item?.name || name}" added.`);
        return true;
    } catch (err) {
        const msg = err?.response?.data?.errors?.name?.[0]
            || err?.response?.data?.message
            || 'Failed to add work preference.';
        ElMessage.error(msg);
        return false;
    } finally {
        prefSaving.value = false;
    }
};

const addQuickPref = async () => {
    const ok = await createWorkPref(quickNewPref.value, true);
    if (ok) quickNewPref.value = '';
};

const addDialogPref = async () => {
    const ok = await createWorkPref(dialogNewPref.value, false);
    if (ok) dialogNewPref.value = '';
};

const startEditPref = (opt) => {
    editingPrefId.value = opt.id;
    editingPrefName.value = opt.name;
};

const cancelEditPref = () => {
    editingPrefId.value = null;
    editingPrefName.value = '';
};

const saveEditPref = async (opt) => {
    const name = (editingPrefName.value || '').trim();
    if (!name) {
        ElMessage.warning('Work preference name cannot be empty.');
        return;
    }
    if (name === opt.name) {
        cancelEditPref();
        return;
    }
    prefSaving.value = true;
    try {
        const res = await axios.post(route('admin.work-preferences.update', opt.id), { name, _method: 'PUT' });
        workPrefOptions.value = res.data.list || [];
        const oldName = res.data.old_name;
        if (oldName && Array.isArray(form.value.work_preferences)) {
            form.value.work_preferences = form.value.work_preferences.map(p => (p === oldName ? name : p));
        }
        cancelEditPref();
        ElMessage.success('Work preference updated.');
    } catch (err) {
        const msg = err?.response?.data?.errors?.name?.[0]
            || err?.response?.data?.message
            || 'Failed to update work preference.';
        ElMessage.error(msg);
    } finally {
        prefSaving.value = false;
    }
};

const deletePref = async (opt) => {
    try {
        await ElMessageBox.confirm(
            `Remove "${opt.name}" from Work Preferences list?`,
            'Delete Work Preference',
            {
                confirmButtonText: 'Delete',
                cancelButtonText: 'Cancel',
                type: 'warning',
            }
        );
    } catch {
        return;
    }

    prefSaving.value = true;
    try {
        const res = await axios.post(route('admin.work-preferences.delete', opt.id), { _method: 'DELETE' });
        workPrefOptions.value = res.data.list || [];
        if (Array.isArray(form.value.work_preferences)) {
            form.value.work_preferences = form.value.work_preferences.filter(p => p !== opt.name);
        }
        ElMessage.success(`"${opt.name}" deleted.`);
    } catch (err) {
        const msg = err?.response?.data?.message || 'Failed to delete work preference.';
        ElMessage.error(msg);
    } finally {
        prefSaving.value = false;
    }
};

const onFotoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.value.foto = file;
        fotoPreview.value = URL.createObjectURL(file);
    }
};

const onFotoSimChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.value.foto_sim = file;
        fotoSimPreview.value = URL.createObjectURL(file);
    }
};

const onFotoPassportChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.value.foto_passport = file;
        fotoPassportPreview.value = URL.createObjectURL(file);
    }
};

const submitForm = (openPdfAfterSave = false) => {
    loading.value = true;
    form.value.direct_pdf = openPdfAfterSave ? 1 : 0;

    const url = props.editMode
        ? route('admin.pekerja.update', props.value.id)
        : route('admin.pekerja.store');

    router.post(url, form.value, {
        forceFormData: true,
        onError: (errs) => {
            const firstMsg = Object.values(errs || {})[0] || 'Failed to save biodata. Please check all required fields.';
            ElMessage.error(firstMsg);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        onFinish: () => {
            loading.value = false;
        }
    });
};
</script>

