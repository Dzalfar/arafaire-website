<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h4 mb-0 fw-bold">WhatsApp &amp; Client Account Settings</h2>
                    <small class="text-muted">Owner Only — configure Brunei Admin WhatsApp number, client account validity, and message templates</small>
                </div>
            </div>

            <div class="block rounded bordered">
                <div class="block-content p-4">
                    <el-form label-position="top" @submit.prevent="submit">
                        <el-row :gutter="20">
                            <el-col :md="8">
                                <el-form-item label="Brunei Admin WhatsApp Number" required>
                                    <el-input v-model="form.brunei_admin_number" placeholder="e.g. 6738927926" size="large" />
                                    <small class="text-muted">Destination for public enquiries &amp; client worker selections.</small>
                                </el-form-item>
                            </el-col>
                            <el-col :md="4">
                                <el-form-item label="Client Account Validity (Days)" required>
                                    <el-input-number v-model="form.account_valid_days" :min="1" :max="30" size="large" class="w-100" />
                                    <small class="text-muted d-block">Counted from first login.</small>
                                </el-form-item>
                            </el-col>
                        </el-row>

                        <el-form-item label="Public Enquiry Message Template ({nama}, {no_wa}, {kebutuhan}, {keterangan})" required>
                            <el-input v-model="form.enquiry_template" type="textarea" :rows="2" />
                        </el-form-item>

                        <el-form-item label="Client Account Delivery Template ({nama}, {url_portal}, {username}, {password}, {valid_days})" required>
                            <el-input v-model="form.account_template" type="textarea" :rows="4" />
                        </el-form-item>

                        <el-form-item label="Worker Selection Message Template ({username}, {daftar_pekerja})" required>
                            <el-input v-model="form.selection_template" type="textarea" :rows="2" />
                        </el-form-item>

                        <el-button type="primary" native-type="submit" :loading="loading" size="large">
                            <i class="fa fa-save me-2"></i> Save Settings
                        </el-button>
                    </el-form>
                </div>
            </div>
        </div>
    </base-layout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';

const props = defineProps({
    setting: {
        type: Object,
        required: true,
    },
});

const loading = ref(false);
const form = ref({
    brunei_admin_number: props.setting.brunei_admin_number || '6738927926',
    account_valid_days: props.setting.account_valid_days || 3,
    enquiry_template: props.setting.enquiry_template || '',
    account_template: props.setting.account_template || '',
    selection_template: props.setting.selection_template || '',
});

const submit = () => {
    loading.value = true;
    router.post(route('admin.wa-setting.update'), { ...form.value, _method: 'put' }, {
        onSuccess: () => ElMessage.success('WhatsApp settings saved successfully!'),
        onError: () => ElMessage.error('Please check your form inputs.'),
        onFinish: () => { loading.value = false; },
    });
};
</script>
