<script setup lang="ts">
import { computed } from 'vue';
import { Form, Head, usePage } from '@inertiajs/vue3';
import { logout } from '@/routes';

const page = usePage();
const user = computed(() => page.props.auth.user);

const roleLabels = {
    1: 'User',
    98: 'Admin',
    99: 'Super Admin',
} as const;

const roleLabel = computed(() => {
    if (!user.value) {
        return '';
    }

    return roleLabels[user.value.role];
});
</script>

<template>
    <div class="min-h-screen bg-base-200">
        <Head title="Dashboard" />

        <header class="navbar bg-base-100 px-4 shadow-sm">
            <div class="flex-1">
                <span class="text-lg font-semibold">{{ page.props.name }}</span>
            </div>
            <div class="flex-none">
                <Form v-bind="logout.form()" #default="{ processing }">
                    <button
                        type="submit"
                        class="btn btn-ghost btn-sm"
                        :disabled="processing"
                    >
                        Keluar
                    </button>
                </Form>
            </div>
        </header>

        <main class="mx-auto max-w-3xl px-6 py-10">
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h1 class="card-title text-2xl">
                        Selamat datang, {{ user?.name }}
                    </h1>
                    <p class="text-base-content/70">{{ user?.email }}</p>
                    <div class="mt-2">
                        <span class="badge badge-primary">{{ roleLabel }}</span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
