<script setup lang="ts">
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';
import FrontLayout from '@/layouts/FrontLayout.vue';
import { getRoleLabel } from '@/lib/roles';

defineOptions({ layout: FrontLayout });

const page = usePage();
const user = computed(() => page.props.auth.user);
const roleLabel = computed(() =>
    user.value ? getRoleLabel(user.value.role) : '',
);
</script>

<template>
    <div class="flex flex-1 flex-col bg-base-200">
        <Head title="Dashboard" />

        <section class="mx-auto w-full max-w-3xl px-6 py-10">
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
        </section>
    </div>
</template>
