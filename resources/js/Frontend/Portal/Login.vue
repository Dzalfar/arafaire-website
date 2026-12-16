<template>
    <base-layout title="Client Portal Login">
        <section class="py-5" style="min-height: 75vh; background: linear-gradient(180deg, #F4F9F7 0%, #FFFFFF 100%);">
            <div class="container py-4">
                <div class="row justify-content-center">
                    <div class="col-md-6 col-lg-5">
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="border: 1px solid #DDEBE6 !important;">
                            <div class="text-center mb-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 56px; height: 56px; background: #0E4D45; color: #D4AF37;">
                                    <i class="fa fa-user-shield fa-lg"></i>
                                </div>
                                <h2 class="h4 fw-bold mb-1" style="color: #0E4D45;">Client Portal Login</h2>
                                <p class="small text-muted mb-0">
                                    Enter the username &amp; password provided by Arafaire Admin.
                                </p>
                            </div>

                            <el-alert
                                v-if="form.errors.login"
                                :title="form.errors.login"
                                type="error"
                                :closable="false"
                                class="mb-3"
                            />

                            <form @submit.prevent="submit" autocomplete="off">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small" style="color: #0E4D45;">Username</label>
                                    <el-input
                                        v-model="form.username"
                                        name="portal_client_username"
                                        placeholder="e.g. client-4821"
                                        size="large"
                                        autocomplete="off"
                                        @keydown.enter.prevent="focusPassword"
                                    />
                                    <div v-if="form.errors.username" class="text-danger small mt-1">{{ form.errors.username }}</div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold small" style="color: #0E4D45;">Password</label>
                                    <el-input
                                        ref="passwordInput"
                                        v-model="form.password"
                                        name="portal_client_password"
                                        :type="showPassword ? 'text' : 'password'"
                                        placeholder="Enter password"
                                        size="large"
                                        autocomplete="new-password"
                                        @keydown.enter.prevent="submit"
                                    >
                                        <template #suffix>
                                            <button
                                                type="button"
                                                class="btn btn-link p-0 border-0 text-muted"
                                                tabindex="-1"
                                                @click="showPassword = !showPassword"
                                                :title="showPassword ? 'Hide password' : 'Show password'"
                                            >
                                                <i :class="showPassword ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                            </button>
                                        </template>
                                    </el-input>
                                    <div v-if="form.errors.password" class="text-danger small mt-1">{{ form.errors.password }}</div>
                                </div>

                                <button
                                    type="submit"
                                    class="btn w-100 py-2 fw-semibold text-white rounded-3"
                                    style="background: #0E4D45;"
                                    :disabled="form.processing"
                                >
                                    {{ form.processing ? 'Signing in...' : 'Sign In to Client Portal' }}
                                </button>
                            </form>

                            <div class="text-center mt-4 pt-3 border-top small text-muted">
                                Don't have an account yet?
                                <Link :href="route('enquiry.create')" class="fw-semibold text-decoration-none" style="color: #0E4D45;">
                                    Send an Enquiry first
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </base-layout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';

const showPassword = ref(false);
const passwordInput = ref(null);
const form = useForm({
    username: '',
    password: '',
});

const focusPassword = () => {
    passwordInput.value?.focus();
};

const submit = () => {
    form.post(route('portal.login.submit'));
};
</script>
