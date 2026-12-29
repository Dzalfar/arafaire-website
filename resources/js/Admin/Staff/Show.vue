<template>
    <base-layout title="Detail Relawan">
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center">
                <span>Detail Staff</span>
                <div class="space-x-1">
                    <a :href="route('admin.staff.edit', {id : data.id})" class="ep-button">
                        <i class="si si-note me-1"></i>
                        Ubah
                    </a>
                    <el-button type="danger" @click.prevent="hapus(data.id)">
                        <i class="si si-trash me-1"></i>
                        Hapus
                    </el-button>
                </div>
            </div>
            <div class="block block-rounded block-bordered">
                <div class="block-content p-3">
                    <el-descriptions :column="2" border>
                        <el-descriptions-item label="Nama Lengkap">{{ data.nama }}</el-descriptions-item>
                        <el-descriptions-item label="Email">{{ data.email }}</el-descriptions-item>
                        <el-descriptions-item label="Username">{{ data.username }}</el-descriptions-item>
                        <el-descriptions-item label="level">{{ data.level_label }}</el-descriptions-item>
                        <el-descriptions-item label="Dibuat">{{ format_date(data.created_at) }}</el-descriptions-item>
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
                this.$inertia.post(this.route('admin.staff.delete', { id: id }), { _method: 'delete' }, {
                    preserveScroll: true,
                    onSuccess: () => {
                        ElMessage({
                            type: 'success',
                            message: 'Data deleted successfully!',
                        });
                        this.$inertia.visit(this.route('admin.staff.index'));
                    },
                    onError: () => {
                        ElMessage.error('Failed to delete staff account.');
                    },
                });
            });
        },
    }
}
</script>