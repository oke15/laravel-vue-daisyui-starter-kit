<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import FrontLayout from '@/layouts/FrontLayout.vue';
import { dashboard, login } from '@/routes';

defineOptions({ layout: FrontLayout });

const page = usePage();
</script>

<template>
    <div class="flex flex-1 flex-col bg-base-200">
        <Head title="Welcome" />

        <section
            class="flex flex-1 flex-col items-center justify-center gap-6 px-6 py-16 text-center"
        >
            <div class="space-y-3">
                <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
                    {{ page.props.name }}
                </h1>
                <p class="mx-auto max-w-md text-base text-base-content/70">
                    Starter kit Laravel, Vue, Inertia, dan DaisyUI dengan
                    autentikasi Google.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-3">
                <Link
                    v-if="page.props.auth.user"
                    :href="dashboard.url()"
                    class="btn btn-primary"
                >
                    Buka Dashboard
                </Link>
                <Link v-else :href="login.url()" class="btn btn-primary">
                    Masuk
                </Link>
            </div>
        </section>
    </div>
</template>
