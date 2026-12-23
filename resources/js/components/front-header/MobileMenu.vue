<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { login } from '@/routes';
import type { User } from '@/types';
import FrontNavLinks from './FrontNavLinks.vue';
import LogoutButton from './LogoutButton.vue';
import UserSummary from './UserSummary.vue';

const props = defineProps<{
    user: User | null;
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();

const loginUrl = login.url();
</script>

<template>
    <details class="dropdown dropdown-end lg:hidden" :open="props.open">
        <summary
            class="btn btn-square btn-ghost"
            :aria-expanded="props.open"
            :aria-label="
                props.open ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            "
            aria-controls="mobile-menu"
            @click.prevent="emit('update:open', !props.open)"
        >
            <svg
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </summary>

        <div
            id="mobile-menu"
            class="dropdown-content mt-2 w-64 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
        >
            <FrontNavLinks
                :user="user"
                @navigate="emit('update:open', false)"
            />

            <div class="my-2 border-t border-base-300"></div>

            <template v-if="user">
                <UserSummary :user="user" />

                <div class="pt-2">
                    <LogoutButton @navigate="emit('update:open', false)" />
                </div>
            </template>

            <div v-else class="p-1">
                <Link
                    :href="loginUrl"
                    class="btn w-full btn-primary btn-sm"
                    @click="emit('update:open', false)"
                >
                    Masuk
                </Link>
            </div>
        </div>
    </details>
</template>
