<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { dashboard, home } from '@/routes';
import type { User } from '@/types';

withDefaults(
    defineProps<{
        user: User | null;
        horizontal?: boolean;
    }>(),
    {
        horizontal: false,
    },
);

const emit = defineEmits<{
    navigate: [];
}>();

const homeUrl = home.url();
const dashboardUrl = dashboard.url();

const page = usePage();
const currentPath = computed(() => page.url.split('?')[0]);

const isHomeActive = computed(() => currentPath.value === homeUrl);
const isDashboardActive = computed(
    () =>
        currentPath.value === dashboardUrl ||
        currentPath.value.startsWith(`${dashboardUrl}/`),
);
</script>

<template>
    <ul
        class="menu gap-1"
        :class="horizontal ? 'menu-horizontal px-1' : 'w-full p-0'"
    >
        <li>
            <Link
                :href="homeUrl"
                :class="{ 'menu-active': isHomeActive }"
                :aria-current="isHomeActive ? 'page' : undefined"
                @click="emit('navigate')"
                view-transition
            >
                <svg
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M3 10.5 12 3l9 7.5" />
                    <path d="M5 9.5V21h14V9.5" />
                    <path d="M9.5 21v-6h5v6" />
                </svg>
                Beranda
            </Link>
        </li>
        <li v-if="user">
            <Link
                :href="dashboardUrl"
                :class="{ 'menu-active': isDashboardActive }"
                :aria-current="isDashboardActive ? 'page' : undefined"
                @click="emit('navigate')"
                view-transition
            >
                <svg
                    class="size-4"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="3" y="3" width="7" height="7" rx="1.5" />
                    <rect x="14" y="3" width="7" height="7" rx="1.5" />
                    <rect x="3" y="14" width="7" height="7" rx="1.5" />
                    <rect x="14" y="14" width="7" height="7" rx="1.5" />
                </svg>
                Dashboard
            </Link>
        </li>
    </ul>
</template>
