<script setup>
import { computed, watch } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import AdminLayout from '../Layout.vue';

const props = defineProps({
    user: { type: Object, default: null },
    // [{ value, label, description, custom, permissions: [...], assignable }]
    roles: { type: Array, default: () => [] },
    // [{ key, label, permissions: [{ key, label, description, implies: [...] }] }]
    modules: { type: Array, default: () => [] },
    // Permissions the signed-in user may hand out (everything for an admin)
    grantable: { type: Array, default: () => [] },
    // Editing your own account: role and permissions are locked
    isSelf: { type: Boolean, default: false },
});

const isEdit = !!props.user;

const form = useForm({
    name: props.user?.name || '',
    email: props.user?.email || '',
    password: '',
    role: isEdit ? (props.user.role ?? null) : 'receptionist',
    permissions: [...(props.user?.permissions || [])],
});

const definitions = computed(() => {
    const map = {};
    props.modules.forEach((module) => module.permissions.forEach((permission) => { map[permission.key] = permission; }));
    return map;
});

// A permission plus everything it implies (e.g. bookings.manage -> bookings.view)
const withImplied = (keys) => {
    const result = new Set();
    const queue = [...keys];
    while (queue.length) {
        const key = queue.shift();
        if (result.has(key) || !definitions.value[key]) continue;
        result.add(key);
        queue.push(...(definitions.value[key].implies || []));
    }
    return result;
};

const selectedRole = computed(() => props.roles.find((role) => role.value === form.role) || null);
const isCustom = computed(() => !!selectedRole.value?.custom);
const locked = computed(() => props.isSelf);

const effective = computed(() => {
    if (!selectedRole.value) return new Set();
    return isCustom.value ? withImplied(form.permissions) : new Set(selectedRole.value.permissions);
});

const totalPermissions = computed(() => Object.keys(definitions.value).length);

// Which ticked permission forces this one on (shown as "Included with …")
const forcedBy = (key) => {
    if (!isCustom.value) return null;
    const source = form.permissions.find((other) => other !== key && withImplied([other]).has(key));
    return source ? definitions.value[source]?.label : null;
};

const canTick = (key) => isCustom.value && !locked.value && props.grantable.includes(key) && !forcedBy(key);

const toggle = (key) => {
    if (!canTick(key)) return;
    if (form.permissions.includes(key)) {
        form.permissions = form.permissions.filter((item) => item !== key);
    } else {
        form.permissions = [...form.permissions, key];
    }
};

const moduleKeys = (module) => module.permissions.map((permission) => permission.key).filter((key) => props.grantable.includes(key));
const moduleAllTicked = (module) => moduleKeys(module).every((key) => effective.value.has(key));
const toggleModule = (module) => {
    const keys = moduleKeys(module);
    if (moduleAllTicked(module)) {
        form.permissions = form.permissions.filter((key) => !keys.includes(key));
    } else {
        form.permissions = [...new Set([...form.permissions, ...keys])];
    }
};

// Switching from a preset to "Specific user" starts from that preset's permissions
let previousRole = form.role;
watch(() => form.role, (role) => {
    const previous = props.roles.find((item) => item.value === previousRole);
    const next = props.roles.find((item) => item.value === role);
    if (next?.custom && form.permissions.length === 0 && previous && !previous.custom) {
        form.permissions = previous.permissions.filter((key) => props.grantable.includes(key));
    }
    previousRole = role;
});

const permissionsError = computed(() => {
    if (form.errors.permissions) return form.errors.permissions;
    const key = Object.keys(form.errors).find((name) => name.startsWith('permissions.'));
    return key ? form.errors[key] : null;
});

const roleCardClass = (role) => {
    const selected = form.role === role.value;
    const disabled = locked.value || !role.assignable;
    return [
        'flex items-start gap-3 p-4 rounded-lg border-2 transition-all',
        selected ? 'border-amber-500 bg-amber-50' : 'border-slate-200',
        disabled ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer',
        !selected && !disabled ? 'hover:border-slate-300' : '',
    ];
};

const submit = () => {
    const transform = (data) => ({
        ...data,
        permissions: isCustom.value ? data.permissions : [],
    });
    if (isEdit) {
        form.transform(transform).put(`/admin/users/${props.user.id}`);
    } else {
        form.transform(transform).post('/admin/users');
    }
};
</script>

<template>
    <AdminLayout>
        <template #title>{{ isEdit ? 'Edit User' : 'Create User' }}</template>
        <template #actions>
            <Link href="/admin/users" class="inline-flex items-center px-4 py-2 bg-white text-slate-700 text-sm font-medium rounded-lg border border-slate-300 hover:bg-slate-50 transition-colors mr-3">
                <i class="bi bi-arrow-left mr-2"></i> Back
            </Link>
            <button
                @click="submit"
                :disabled="form.processing"
                class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition-colors flex items-center gap-2"
            >
                <i class="bi bi-check-lg"></i>
                {{ isEdit ? 'Update User' : 'Create User' }}
            </button>
        </template>

        <div class="max-w-4xl">
            <form @submit.prevent="submit" class="space-y-6">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">User Information</h3>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Full Name *</label>
                        <input
                            type="text"
                            v-model="form.name"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            required
                            placeholder="John Smith"
                        >
                        <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-1">Email Address *</label>
                        <input
                            type="email"
                            v-model="form.email"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            required
                            placeholder="john@example.com"
                        >
                        <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Password {{ isEdit ? '(leave blank to keep current)' : '*' }}
                        </label>
                        <input
                            type="password"
                            v-model="form.password"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-amber-500"
                            :required="!isEdit"
                            placeholder="••••••••"
                        >
                        <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
                        <p class="text-xs text-slate-500 mt-1">Minimum 8 characters</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-lg font-semibold text-slate-800 mb-1">Role</h3>
                    <p class="text-sm text-slate-500 mb-4">Decides which sections of the admin panel this person can see and what they can change.</p>

                    <div v-if="locked" class="mb-4 flex items-center gap-2 px-4 py-3 rounded-lg text-sm bg-slate-50 border border-slate-200 text-slate-600">
                        <i class="bi bi-lock"></i>
                        You can't change your own role or permissions. Ask another administrator.
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label v-for="role in roles" :key="role.value" :class="roleCardClass(role)">
                            <input
                                type="radio"
                                name="role"
                                :value="role.value"
                                v-model="form.role"
                                :disabled="locked || !role.assignable"
                                class="mt-0.5 w-4 h-4 text-amber-600 border-slate-300 focus:ring-amber-500"
                            >
                            <div>
                                <span class="font-medium text-slate-800">{{ role.label }}</span>
                                <p class="text-sm text-slate-500">{{ role.description }}</p>
                                <p v-if="!role.assignable && !locked" class="text-xs text-slate-400 mt-1">Only an administrator can assign this role.</p>
                            </div>
                        </label>
                    </div>

                    <label :class="['mt-3 flex items-center gap-3 px-4 py-3 rounded-lg border transition-all', form.role === null ? 'border-red-300 bg-red-50' : 'border-slate-200', locked ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer hover:border-slate-300']">
                        <input
                            type="radio"
                            name="role"
                            :value="null"
                            v-model="form.role"
                            :disabled="locked"
                            class="w-4 h-4 text-red-600 border-slate-300 focus:ring-red-500"
                        >
                        <div>
                            <span class="text-sm font-medium text-slate-700">No access</span>
                            <span class="text-sm text-slate-500"> — the account is kept but cannot sign in to the admin panel.</span>
                        </div>
                    </label>

                    <p v-if="form.errors.role" class="text-red-500 text-sm mt-2">{{ form.errors.role }}</p>
                </div>

                <div v-if="selectedRole" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <div class="flex flex-wrap items-start justify-between gap-2 mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-800">Permissions</h3>
                            <p class="text-sm text-slate-500">
                                <template v-if="isCustom && !locked">Tick exactly what this person may see and do. "Manage" includes "view".</template>
                                <template v-else>Included in the {{ selectedRole.label }} role (read-only). Choose "Specific user" to pick permissions one by one.</template>
                            </p>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 whitespace-nowrap">
                            {{ effective.size }} of {{ totalPermissions }}
                        </span>
                    </div>

                    <p v-if="permissionsError" class="mb-4 text-red-500 text-sm">{{ permissionsError }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div v-for="module in modules" :key="module.key" class="rounded-lg border border-slate-200">
                            <div class="flex items-center justify-between px-4 py-2.5 bg-slate-50 border-b border-slate-200 rounded-t-lg">
                                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">{{ module.label }}</span>
                                <button
                                    v-if="isCustom && !locked && moduleKeys(module).length"
                                    type="button"
                                    class="text-xs text-amber-600 hover:underline"
                                    @click="toggleModule(module)"
                                >{{ moduleAllTicked(module) ? 'Clear' : 'Select all' }}</button>
                            </div>
                            <div class="p-2">
                                <label
                                    v-for="permission in module.permissions"
                                    :key="permission.key"
                                    :class="['flex items-start gap-3 px-2 py-2 rounded-lg', canTick(permission.key) ? 'cursor-pointer hover:bg-slate-50' : 'cursor-default']"
                                >
                                    <input
                                        type="checkbox"
                                        :checked="effective.has(permission.key)"
                                        :disabled="!canTick(permission.key)"
                                        @change="toggle(permission.key)"
                                        class="mt-0.5 w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500 disabled:opacity-60"
                                    >
                                    <span>
                                        <span :class="['block text-sm font-medium', effective.has(permission.key) ? 'text-slate-800' : 'text-slate-500']">{{ permission.label }}</span>
                                        <span v-if="permission.description" class="block text-xs text-slate-500">{{ permission.description }}</span>
                                        <span v-if="forcedBy(permission.key)" class="block text-xs text-amber-600">Included with "{{ forcedBy(permission.key) }}"</span>
                                        <span v-else-if="isCustom && !locked && !grantable.includes(permission.key)" class="block text-xs text-slate-400">You can't grant this permission.</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
