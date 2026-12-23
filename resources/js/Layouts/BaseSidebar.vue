<template>

    <div id="sidebar">
        <div class="sidebar-content">
            <!-- Side Header -->
            <div class="d-flex justify-content-center p-3 border-bottom">
                <!-- Logo -->
                <Link
                    :href="$page.props.user?.level === 'admin_indonesia' ? route('admin.pekerja.index') : route('admin.dashboard')"
                    class="text-decoration-none d-flex align-items-center justify-content-center w-100"
                >
                    <img src="/images/logo/logo-arafaire.png" alt="Arafaire Employment Agency" class="w-100" style="max-height: 52px; object-fit: contain;" />
                </Link>
                <!-- END Logo -->
            </div>
            <!-- END Side Header -->

            <!-- Sidebar Scrolling -->

            <!-- <div class="js-sidebar-scroll"> -->
                <!-- Side Navigation -->
                <simplebar data-simplebar-auto-hide="false" class="js-sidebar-scroll">
                    <div class="content-side content-side-full pb-5">
                        <base-navigation :nodes="$page.props.menu"></base-navigation>
                    </div>
                </simplebar>
                <!-- END Side Navigation -->
            <!-- </div> -->
            <!-- END Sidebar Scrolling -->
        </div>
    </div>

</template>

<script>
import BaseNavigation from './BaseNavigation.vue';
import simplebar from 'simplebar-vue';
import { Link } from '@inertiajs/vue3';
export default {
    name : 'BaseSidebar',
    components : {
        BaseNavigation,
        simplebar,
        Link
    },
}
</script>

<style scoped>
.brand-badge {
    width: 40px;
    height: 40px;
    background-color: #114455;
    color: #fff;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 20px;
    flex-shrink: 0;
}
</style>