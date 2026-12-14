<template>
    <footer id="page-footer" class="bg-footer text-white">
        <div class="content py-5">
            <el-row :gutter="24" class="mb-4 align-items-center">
                <el-col :xs="24" :md="10" class="mb-4 mb-md-0">
                    <img src="/images/logo/logo-arafaire-white.png" alt="Arafaire Employment Agency" style="height: 56px; width: auto; object-fit: contain;" class="mb-3" />
                    <p class="small mb-3" style="color: #A8D5B5;">
                        Connecting Talent · Building Futures · Creating Opportunities. Reliable recruitment for households, families, and businesses in Brunei Darussalam.
                    </p>

                    <!-- Social Media -->
                    <div class="d-flex flex-column gap-2 mb-3 small">
                        <a href="https://www.instagram.com/Arafaire_Employment_Agency" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="flex-shrink-0">
                                <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm8.75 2.75a1 1 0 1 1 0 2 1 1 0 0 1 0-2zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/>
                            </svg>
                            <span>Arafaire_Employment_Agency</span>
                        </a>
                        <a href="https://www.tiktok.com/search?q=Arafaire%20Employment%20Agency" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="flex-shrink-0">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/>
                            </svg>
                            <span>Arafaire Employment Agency</span>
                        </a>
                        <a href="https://www.facebook.com/search/top?q=Arafaire%20Employment%20Agency" target="_blank" rel="noopener noreferrer" class="footer-social-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24" class="flex-shrink-0">
                                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/>
                            </svg>
                            <span>Arafaire Employment Agency</span>
                        </a>
                    </div>

                    <!-- Alamat Lokasi & Machine-Readable Contact -->
                    <div class="d-flex flex-column gap-2 small text-white-50 mb-3">
                        <a href="tel:+6738927926" class="footer-social-link">
                            <i class="fa fa-phone flex-shrink-0" style="color: #A8D5B5;"></i>
                            <span>+673 892 7926</span>
                        </a>
                        <a href="mailto:info@arafaire.com" class="footer-social-link">
                            <i class="fa fa-envelope flex-shrink-0" style="color: #A8D5B5;"></i>
                            <span>info@arafaire.com</span>
                        </a>
                        <div class="d-flex align-items-start gap-2">
                            <i class="fa fa-map-marker-alt mt-1 flex-shrink-0" style="color: #A8D5B5;"></i>
                            <div>
                                Unit No.9, Block A, 2nd Floor<br />
                                Simpang 188, Jalan Babu Raja,<br />
                                Kiarong, Brunei Muara BE1318,<br />
                                Brunei Darussalam
                            </div>
                        </div>
                    </div>
                </el-col>
                <el-col :xs="24" :md="14">
                    <div class="maps-wrapper">
                        <iframe 
                            src="https://maps.google.com/maps?q=Simpang%20188%2C%20Jalan%20Babu%20Raja%2C%20Kiarong%2C%20Brunei%20Darussalam&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                            width="100%" 
                            height="250" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </el-col>
            </el-row>

            <el-row justify="center" class="pt-3" style="border-top: 1px solid rgba(168, 213, 181, 0.25);">
                <el-col :xs="24" class="text-center">
                    <nav aria-label="Footer" class="d-flex flex-wrap justify-content-center gap-3 mb-2 small">
                        <Link href="/tentang-kami" class="footer-social-link">About Us</Link>
                        <Link href="/layanan" class="footer-social-link">Services</Link>
                        <Link href="/lowongan" class="footer-social-link">Available Jobs</Link>
                        <Link href="/panduan" class="footer-social-link">Guide</Link>
                        <Link href="/enquiry" class="footer-social-link">Contact</Link>
                        <Link href="/terms" class="footer-social-link">Terms of Service</Link>
                        <Link href="/privacy" class="footer-social-link">Privacy Policy</Link>
                    </nav>
                    <p class="text-sm mb-0" style="color: #A8D5B5;">
                        &copy; 2026 Arafaire Employment Agency. Licensed No. PJB/LPA/2026/159
                    </p>
                </el-col>
            </el-row>
        </div>
    </footer>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<style scoped>
.bg-footer {
    background-color: #24413E;
}
.maps-wrapper {
    width: 100%;
    overflow: hidden;
    border-radius: 8px;
}
.footer-social-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: rgba(255, 255, 255, 0.85);
    text-decoration: none;
    transition: color 0.2s ease;
}
.footer-social-link:hover {
    color: #ffffff;
}
</style>
