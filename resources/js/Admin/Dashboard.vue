<template>
    <base-layout>
        <div class="content">
            <div class="content-heading d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="h4 mb-0 fw-bold">Arafaire Employment Agency Dashboard</h2>
                    <small class="text-muted">Overview of Incoming, Available, and Placed Workers</small>
                </div>
                <div class="d-flex gap-2">
                    <el-button type="primary" :tag="Link" :href="route('admin.pekerja.create')">
                        <i class="fa fa-plus me-1"></i> Add Worker Biodata
                    </el-button>
                    <el-button type="success" :tag="Link" :href="route('admin.laporan.index')">
                        <i class="fa fa-file-excel me-1"></i> Excel &amp; PDF Reports
                    </el-button>
                </div>
            </div>

            <!-- Main Statistics Cards -->
            <el-row :gutter="20" class="mb-4">
                <el-col :xs="24" :sm="12" :md="8" v-for="(d, i) in stats" :key="i" class="mb-3">
                    <el-card class="rounded shadow-sm" shadow="hover">
                        <div class="text-muted fw-semibold mb-1">{{ d.label }}</div>
                        <div class="fs-2 fw-bold" :style="{ color: d.color }">{{ d.value }}</div>
                    </el-card>
                </el-col>
            </el-row>

            <!-- Quick Daily, Monthly, Yearly Summary -->
            <el-row :gutter="20" class="mb-4" v-if="periodStats">
                <el-col :md="8" class="mb-3">
                    <el-card shadow="hover">
                        <template #header>
                            <div class="fw-bold">Today's Summary</div>
                        </template>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Incoming Workers Today:</span>
                            <strong class="text-primary">{{ periodStats.hari_ini?.masuk || 0 }} Workers</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Placed Workers Today:</span>
                            <strong class="text-success">{{ periodStats.hari_ini?.diterima || 0 }} Workers</strong>
                        </div>
                    </el-card>
                </el-col>
                <el-col :md="8" class="mb-3">
                    <el-card shadow="hover">
                        <template #header>
                            <div class="fw-bold">This Month's Summary</div>
                        </template>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Incoming Workers This Month:</span>
                            <strong class="text-primary">{{ periodStats.bulan_ini?.masuk || 0 }} Workers</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Placed Workers This Month:</span>
                            <strong class="text-success">{{ periodStats.bulan_ini?.diterima || 0 }} Workers</strong>
                        </div>
                    </el-card>
                </el-col>
                <el-col :md="8" class="mb-3">
                    <el-card shadow="hover">
                        <template #header>
                            <div class="fw-bold">This Year's Summary</div>
                        </template>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Incoming Workers This Year:</span>
                            <strong class="text-primary">{{ periodStats.tahun_ini?.masuk || 0 }} Workers</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Placed Workers This Year:</span>
                            <strong class="text-success">{{ periodStats.tahun_ini?.diterima || 0 }} Workers</strong>
                        </div>
                    </el-card>
                </el-col>
            </el-row>

            <!-- Recent Workers & Recent Employer Orders -->
            <el-row :gutter="20">
                <el-col :md="12" class="mb-4">
                    <el-card shadow="hover">
                        <template #header>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Latest Worker Biodata</span>
                                <Link :href="route('admin.pekerja.index')" class="btn btn-sm btn-primary">View All</Link>
                            </div>
                        </template>
                        <div v-if="recentPekerja && recentPekerja.length > 0">
                            <div v-for="p in recentPekerja" :key="p.id" class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <div class="fw-bold">{{ p.nama }} ({{ p.kode_pekerja }})</div>
                                    <small class="text-muted">{{ p.lowongan?.posisi }} — Joined: {{ p.tanggal_masuk }}</small>
                                </div>
                                <div class="d-flex gap-1 align-items-center">
                                    <el-tag :type="p.status === 'diterima' ? 'success' : 'primary'" size="small">{{ p.status_label }}</el-tag>
                                    <a :href="route('admin.pekerja.pdf', p.id)" target="_blank" class="btn btn-sm btn-danger ms-1" title="Print PDF">
                                        <i class="fa fa-file-pdf"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <el-empty v-else description="No worker biodata yet" :image-size="60" />
                    </el-card>
                </el-col>

                <el-col :md="12" class="mb-4">
                    <el-card shadow="hover">
                        <template #header>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Latest Employer Orders (Via Web)</span>
                                <Link :href="route('admin.pemesanan.index')" class="btn btn-sm btn-success">View All</Link>
                            </div>
                        </template>
                        <div v-if="recentPemesanan && recentPemesanan.length > 0">
                            <div v-for="o in recentPemesanan" :key="o.id" class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <div>
                                    <div class="fw-bold">{{ o.nama_majikan }} ({{ o.no_wa_majikan }})</div>
                                    <small class="text-muted">Selected: <strong>{{ o.pekerja?.nama }}</strong> ({{ o.lowongan?.posisi }})</small>
                                </div>
                                <el-tag :type="o.status === 'diterima' ? 'success' : 'warning'" size="small">
                                    {{ o.status_label }}
                                </el-tag>
                            </div>
                        </div>
                        <el-empty v-else description="No employer orders yet" :image-size="60" />
                    </el-card>
                </el-col>
            </el-row>
        </div>
    </base-layout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    stats: Array,
    periodStats: Object,
    recentPekerja: Array,
    recentPemesanan: Array,
    chartData: Object,
});
</script>
