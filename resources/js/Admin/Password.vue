<template>
    <base-layout>
        <div class="content">
            <el-form label-position="top" label-width="100%" @submit.prevent="submit">
                <div class="content-heading d-flex justify-content-between align-items-center">
                    <span>Change Password</span>
                </div>
                
                <div class="block rounded">
                    <div class="block-content p-4" v-loading="loading">
                        <el-col :span="12">
                            <el-form-item label="Current Password" :error="errors.current_password">
                                <el-input
                                    v-model="form.current_password"
                                    type="password"
                                    placeholder="Enter current password"
                                    show-password
                                    @keydown.enter.prevent="newPasswordInput?.focus()"
                                />
                            </el-form-item>
                        </el-col>
                        <el-col :span="12">
                            <el-form-item label="New Password" :error="errors.password">
                                <el-input
                                    ref="newPasswordInput"
                                    v-model="form.password"
                                    type="password"
                                    placeholder="Enter new password"
                                    show-password
                                    @keydown.enter.prevent="confirmPasswordInput?.focus()"
                                />
                            </el-form-item>
                        </el-col>
                        <el-col :span="12">
                            <el-form-item label="Confirm New Password" :error="errors.password_confirmation">
                                <el-input
                                    ref="confirmPasswordInput"
                                    v-model="form.password_confirmation"
                                    type="password"
                                    placeholder="Confirm new password"
                                    show-password
                                    @keydown.enter.prevent="submit"
                                />
                            </el-form-item>
                        </el-col>
                        <el-button native-type="submit" type="primary" :loading="loading">
                            <i class="fa fa-check me-2"></i>
                            Save
                        </el-button>
                    </div>
                </div>
            </el-form>
        </div>
    </base-layout>
</template>
<script setup>
import { ref, onMounted } from 'vue';
import { useForm, router } from '@inertiajs/vue3';


const props = defineProps({
    errors: {
        type: Object,
        default: () => ({})
    }
});
const loading = ref(false);
const newPasswordInput = ref(null);
const confirmPasswordInput = ref(null);
const form = useForm({
    current_password: null,
    password: null,
    password_confirmation: null,
});

const submit = () => {
    loading.value = true;

    form.post(route('admin.password'), {
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
        onSuccess: () => {
            form.current_password = null;
            form.password = null;
            form.password_confirmation = null;
            return ElMessage({
            type: 'success',
            message: 'Password updated successfully!',
            });
        },
    });
};
</script>