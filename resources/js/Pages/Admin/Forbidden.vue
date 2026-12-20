<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import AdminLayout from './Layout.vue';

defineProps({
    // Custom reason from abort(403, '...'); null for a plain "no permission"
    message: { type: String, default: null },
    // First admin page this user may open (null when they have none)
    home: { type: String, default: null },
});

const logoutForm = useForm({});
const logout = () => logoutForm.post('/logout');
</script>

<template>
    <AdminLayout title="Access denied">
        <div class="max-w-xl mx-auto mt-6">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-8 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-amber-50 flex items-center justify-center mb-4">
                    <i class="bi bi-shield-lock text-2xl text-amber-600"></i>
                </div>
                <h2 class="text-lg font-semibold text-slate-800 mb-2">You don't have permission to view this page</h2>
                <p class="text-sm text-slate-500 mb-6">
                    {{ message || 'Your role does not include this section or action. If you need access, ask an administrator to update your permissions.' }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <Link
                        v-if="home"
                        :href="home"
                        class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors inline-flex items-center gap-2"
                    >
                        <i class="bi bi-arrow-left"></i>
                        Back to the admin panel
                    </Link>
                    <button
                        v-else
                        type="button"
                        @click="logout"
                        class="px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors inline-flex items-center gap-2"
                    >
                        <i class="bi bi-box-arrow-right"></i>
                        Sign out
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
