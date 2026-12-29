<template>
    <base-layout title="Job Details">
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center">
                <span>Job Details</span>
                <div class="space-x-1" v-if="['owner', 'admin_brunei'].includes($page.props.user?.level)">
                    <a :href="route('admin.lowongan.edit', {id : data.id})" class="ep-button">
                        <i class="si si-note me-1"></i>
                        Edit
                    </a>
                    <el-button type="danger" @click.prevent="hapus(data.id)">
                        <i class="si si-trash me-1"></i>
                        Delete
                    </el-button>
                </div>
            </div>
            <div class="block block-rounded block-bordered">
                <div class="block-content p-3">
                    <el-descriptions :column="1">
                        <el-descriptions-item label="Company">{{ data.perusahaan }}</el-descriptions-item>
                        <el-descriptions-item label="Posisi">{{ data.posisi }}</el-descriptions-item>
                        <el-descriptions-item label="Lokasi">{{ data.lokasi }}</el-descriptions-item>
                        <el-descriptions-item label="Skill">{{ data.skill }}</el-descriptions-item>
                        <el-descriptions-item label="Kuota">{{ data.kuota }}</el-descriptions-item>
                        <el-descriptions-item label="Status">
                            <el-tag :type="data.status === 'buka' ? 'success' : 'danger'">{{ data.status === 'buka' ? 'Buka' : 'Tutup' }}</el-tag>
                        </el-descriptions-item>
                        <el-descriptions-item label="Deskripsi">{{ data.deskripsi }}</el-descriptions-item>
                        <el-descriptions-item label="Foto">
                            <img v-if="data.foto" :src="data.foto" alt="Foto Lowongan" style="max-width: 200px;"/>
                            <span v-else>No photo</span>
                        </el-descriptions-item>
                    </el-descriptions>
                </div>
            </div>
        </div>
    </base-layout>
</template>
<script>
import dayjs from 'dayjs';

export default {
    components : {
    },
    data(){
        return {
            active : 0,
            isLoading : false,
            listRekrutan: [],
        }
    },
    props : {
        data : Object,
    },
    computed : {
        getImage(){
            if(this.data.image){
                return this.data.image;
            }
            return "/media/placeholder/avatar.jpg";
        },
        getKTP(){
            if(this.data.ktp){
                return this.data.ktp;
            }
            return "/media/placeholder/ktp.jpg";
        }
    },
    methods : {
        setMenu(index){
            this.active = index;
        },
        zeroPad(num) {
            return num.toString().padStart(3, "0");
        },
        percentage(number, total){
            var percent = (parseInt(number)/total)* 100
            return Math.round(percent);
        },
        format_date(value) {
            if (value) {
                return dayjs(String(value)).format('DD MMMM YYYY');
            }
        },
        hapus(id){
            ElMessageBox.alert('Deleted data cannot be restored!', 'Warning', {
                showCancelButton: true,
                confirmButtonText: 'Yes',
                cancelButtonText: 'No',
                type: 'warning',
            })
            .then(() => {
                this.$inertia.post(this.route('admin.lowongan.delete', { id: id }), { _method: 'delete' }, {
                    preserveScroll: true,
                    onSuccess: () => {
                        ElMessage({
                            type: 'success',
                            message: 'Data deleted successfully!',
                        });
                    },
                    onError: () => {
                        ElMessage.error('Failed to delete job.');
                    },
                });
            });
        },
    }
}
</script>