<template>
    <el-config-provider namespace="ep" :locale="locale">
        <div id="page-container" :class="classContainer" class="arafaire-frontend">
            
            <header id="page-header" class="arafaire-navbar" :class="{ 'is-scrolled': scrolled }"> 
                <div class="content-header">
                    <!-- Left Section: Brand Logo -->
                    <div class="d-flex align-items-center">
                        <Link :href="route('home')" class="header-logo-link text-decoration-none d-flex align-items-center">
                            <img src="/images/logo/logo-arafaire.png" alt="Arafaire Employment Agency" class="header-brand-logo" />
                        </Link>
                    </div>

                    <!-- Right Section: Public Navigation (No User Login) -->
                    <div class="d-flex align-items-center gap-2">
                        <ul class="nav-main nav-main-horizontal nav-main-hover d-none d-lg-flex my-auto">
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('home')">
                                    <span class="nav-main-link-name">Home</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/tentang-kami">
                                    <span class="nav-main-link-name">About</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/layanan">
                                    <span class="nav-main-link-name">Services</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('lowongan')">
                                    <span class="nav-main-link-name">Jobs</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/panduan">
                                    <span class="nav-main-link-name">Guide</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('portal.login')">
                                    <span class="nav-main-link-name">Login</span>
                                </Link>
                            </li>
                        </ul>

                        <Link :href="route('enquiry.create')" class="arafaire-btn arafaire-btn-primary d-none d-lg-inline-flex py-2 px-3 small">
                            <i class="fab fa-whatsapp"></i>
                            WhatsApp Us
                        </Link>

                        <!-- Mobile Hamburger Button -->
                        <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none ms-1" @click.prevent="openMobileSidebar">
                            <i class="fa fa-fw fa-bars"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Mobile Sidebar Overlay -->
            <transition name="fade">
                <div v-if="sidebar" class="mobile-sidebar-overlay" @click="closeMobileSidebar"></div>
            </transition>

            <!-- Mobile Sidebar Drawer -->
            <transition name="slide-sidebar">
                <div v-if="sidebar" class="mobile-sidebar-drawer d-lg-none">
                    <div class="mobile-sidebar-header">
                        <Link :href="route('home')" @click="closeMobileSidebar" class="text-decoration-none d-flex align-items-center">
                            <img src="/images/logo/logo-arafaire.png" alt="Arafaire Employment Agency" style="height: 36px; width: auto; object-fit: contain;" />
                        </Link>
                        <button type="button" class="btn btn-sm btn-alt-danger" @click="closeMobileSidebar">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                    <div class="mobile-sidebar-body">
                        <ul class="nav-main">
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('home')" @click="closeMobileSidebar">
                                    <i class="fa fa-home nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">Home</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/tentang-kami" @click="closeMobileSidebar">
                                    <i class="fa fa-info-circle nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">About</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/layanan" @click="closeMobileSidebar">
                                    <i class="fa fa-concierge-bell nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">Services</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('lowongan')" @click="closeMobileSidebar">
                                    <i class="fa fa-briefcase nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">Jobs</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" href="/panduan" @click="closeMobileSidebar">
                                    <i class="fa fa-book nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">Guide</span>
                                </Link>
                            </li>
                            <li class="nav-main-item">
                                <Link class="nav-main-link" :href="route('portal.login')" @click="closeMobileSidebar">
                                    <i class="fa fa-sign-in-alt nav-main-link-icon"></i>
                                    <span class="nav-main-link-name">Login</span>
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>
            </transition>

            <!-- Main Container -->
            <div id="main-container">
                <slot />
            </div>

            <!-- Floating WhatsApp / Enquiry Button -->
            <Link
                :href="route('enquiry.create')"
                class="floating-wa-btn"
                title="Submit Enquiry & Chat with Arafaire Admin on WhatsApp"
            >
                <i class="fab fa-whatsapp"></i>
                <span class="floating-wa-label d-none d-md-inline">WhatsApp Us</span>
            </Link>

            <Footer/>
        </div>
    </el-config-provider>
</template>

<script setup>
import Footer from './Footer.vue';
import id from 'element-plus/dist/locale/id.mjs'
import { ElConfigProvider } from 'element-plus'
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage();
const sidebar = ref(false);
const scrolled = ref(false);
const lastPosition = ref(0);
const locale = id;

const waLink = computed(() => {
    const rawWa = page.props.admin_wa || '6281234567890';
    let clean = String(rawWa).replace(/[^0-9]/g, '');
    if (clean.startsWith('0')) {
        clean = '62' + clean.substring(1);
    }
    const text = encodeURIComponent('Hello ARAFAIRE Admin, I would like to consult regarding candidate selection.');
    return `https://wa.me/${clean}?text=${text}`;
});

const openMobileSidebar = () => {
    sidebar.value = true;
    document.body.style.overflow = 'hidden';
};

const closeMobileSidebar = () => {
    sidebar.value = false;
    document.body.style.overflow = '';
};

const classContainer = computed(() => {
    return {
        'side-scroll': true,
        'main-content-boxed': true,
        'side-trans-enabled': true,
        'page-header-fixed': scrolled.value,
    }
});

const handleScroll = () => {
    scrolled.value = window.scrollY > 100;
    lastPosition.value = window.scrollY;
};

onMounted(() => {
    window.addEventListener("scroll", handleScroll);
});

onUnmounted(() => {
    window.removeEventListener("scroll", handleScroll);
    document.body.style.overflow = '';
});
</script>

<style scoped>
.arafaire-navbar {
    background-color: rgba(250, 250, 248, 0.96) !important;
    backdrop-filter: blur(8px);
    border-bottom: 1px solid rgba(168, 213, 181, 0.35);
    transition: box-shadow 0.2s ease;
}
.arafaire-navbar.is-scrolled {
    box-shadow: 0 6px 20px rgba(36, 65, 62, 0.08);
}
.arafaire-navbar :deep(.nav-main-link) {
    color: #24413E;
    font-weight: 600;
}
.arafaire-navbar :deep(.nav-main-link:hover) {
    color: #1D7364;
}
.header-brand-logo {
    height: 46px;
    width: auto;
    object-fit: contain;
}
@media (max-width: 575.98px) {
    .header-brand-logo {
        height: 34px;
    }
    .floating-wa-btn {
        bottom: 16px;
        right: 16px;
        padding: 12px;
    }
}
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
}
.mobile-sidebar-overlay {
    position: fixed;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1040;
}
.mobile-sidebar-drawer {
    position: fixed;
    top: 0;
    left: 0;
    width: 280px;
    height: 100vh;
    background-color: #fff;
    z-index: 1050;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    box-shadow: 4px 0 15px rgba(0,0,0,0.15);
}
.mobile-sidebar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid #e9ecef;
}
.mobile-sidebar-body {
    flex: 1;
    padding: 0.5rem 0;
}
.floating-wa-btn {
    position: fixed;
    bottom: 24px;
    right: 24px;
    z-index: 1030;
    background-color: #25d366;
    color: #ffffff !important;
    border-radius: 50px;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}
.floating-wa-btn:hover {
    background-color: #1ebe5d;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(37, 211, 102, 0.6);
}
.floating-wa-btn i {
    font-size: 26px;
    line-height: 1;
}
.floating-wa-label {
    font-weight: 700;
    font-size: 14px;
    letter-spacing: 0.3px;
}
@media (max-width: 767.98px) {
    .floating-wa-btn {
        bottom: 16px;
        right: 16px;
        padding: 12px;
        border-radius: 50%;
    }
    .floating-wa-btn i {
        font-size: 24px;
    }
    .floating-wa-label {
        display: none;
    }
}
</style>
