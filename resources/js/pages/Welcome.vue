<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';

const page = usePage();
</script>

<template>
    <div>
        <Head title="Welcome" />

        <main
            class="flex min-h-screen flex-col items-center justify-center gap-6 bg-base-200 px-6 text-center"
        >
            <div class="space-y-3">
                <h1 class="text-4xl font-bold">{{ page.props.name }}</h1>
                <p class="max-w-md text-base-content/70">
                    Starter kit Laravel, Vue, Inertia, dan DaisyUI dengan
                    autentikasi Google.
                </p>
            </div>

            <div class="flex gap-3">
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
        </main>
    </div>
</template>
