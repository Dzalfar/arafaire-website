<template>
    <base-layout>
        <div class="content">
            <el-form label-position="top" label-width="100%" @submit.prevent="submit">
                <div class="content-heading d-flex justify-content-between align-items-center">
                    <span>{{ editMode ? 'Edit Admin & WhatsApp Number' : 'Add New Staff Admin' }}</span>
                </div>

                <div class="block rounded">
                    <div class="block-content p-4" v-loading="loading">
                        <el-row :gutter="24">
                            <el-col :md="12">
                                <el-form-item label="Full Name" :error="errors?.nama">
                                    <el-input v-model="form.nama" placeholder="Enter Full Name" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="12">
                                <el-form-item label="WhatsApp Number" :error="errors?.no_wa">
                                    <el-input v-model="form.no_wa" placeholder="e.g. 6738927926" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="12">
                                <el-form-item label="Email" :error="errors?.email">
                                    <el-input v-model="form.email" placeholder="Enter Email" />
                                </el-form-item>
                            </el-col>
                            <el-col :md="12">
                                <el-form-item label="Username" :error="errors?.username">
                                    <el-input
                                        v-model="form.username"
                                        placeholder="Enter Username"
                                        @keydown.enter.prevent="$refs.passwordInput?.focus()"
                                    />
                                </el-form-item>
                            </el-col>
                            <el-col :md="12">
                                <el-form-item label="Role" :error="errors?.level">
                                    <el-select v-model="form.level" placeholder="Select Role" class="w-100">
                                        <el-option label="Owner (Full Access)" value="owner"/>
                                        <el-option label="Brunei Admin (Clients, Enquiries, Biodata, Reports)" value="admin_brunei"/>
                                        <el-option label="Indonesia Admin (Create Biodata Only)" value="admin_indonesia"/>
                                    </el-select>
                                </el-form-item>
                            </el-col>
                            <el-col :md="12">
                                <el-form-item :label="editMode ? 'New Password (Leave blank to keep current)' : 'Password'" :error="errors?.password">
                                    <el-input
                                        ref="passwordInput"
                                        v-model="form.password"
                                        type="password"
                                        placeholder="Enter password"
                                        show-password
                                    />
                                </el-form-item>
                            </el-col>
                        </el-row>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <el-button native-type="submit" type="primary" :loading="loading">
                                <i class="fa fa-check me-2"></i> Save
                            </el-button>
                            <el-button
                                v-if="editMode && value && value.id !== $page.props.user?.id"
                                type="danger"
                                plain
                                :loading="deleting"
                                @click="deleteStaff"
                            >
                                <i class="fa fa-trash me-2"></i> Delete Account
                            </el-button>
                        </div>
                    </div>
                </div>
            </el-form>
        </div>
    </base-layout>
</template>

<script>
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import { ElMessage, ElMessageBox } from 'element-plus';

export default {
    props: {
        value: Object,
        editMode: {
            type: Boolean,
            default: false,
        },
        errors: Object,
    },
    data() {
        return {
            form: {
                nama: null,
                email: null,
                username: null,
                no_wa: '6281234567890',
                level: 'admin_brunei',
                password: null,
            },
            loading: false,
            deleting: false,
        };
    },
    created() {
        if (this.editMode && this.value) {
            this.form.nama = this.value.nama;
            this.form.username = this.value.username;
            this.form.email = this.value.email;
            this.form.no_wa = this.value.no_wa || '6281234567890';
            this.form.level = this.value.level;
        }
    },
    methods: {
        submit() {
            this.loading = true;
            let url = this.editMode
                ? this.route('admin.staff.update', { id: this.value.id })
                : this.route('admin.staff.store');
            router.post(url, this.form, {
                onFinish: () => {
                    this.loading = false;
                },
            });
        },
        async deleteStaff() {
            try {
                await ElMessageBox.confirm(
                    `Are you sure you want to delete staff account "${this.value.nama}" (${this.value.username})? This action cannot be undone.`,
                    'Delete Staff Account',
                    {
                        confirmButtonText: 'Delete',
                        cancelButtonText: 'Cancel',
                        type: 'warning',
                    }
                );
            } catch {
                return;
            }

            this.deleting = true;
            try {
                const res = await axios.post(this.route('admin.staff.delete', { id: this.value.id }), { _method: 'DELETE' });
                if (res.data?.failed) {
                    ElMessage.error(res.data.errors || 'Failed to delete staff account.');
                    return;
                }
                ElMessage.success('Staff account deleted successfully.');
                router.visit(this.route('admin.staff.index'));
            } catch (err) {
                ElMessage.error(err.response?.data?.errors || 'Failed to delete staff account.');
            } finally {
                this.deleting = false;
            }
        }
    }
};
</script>
