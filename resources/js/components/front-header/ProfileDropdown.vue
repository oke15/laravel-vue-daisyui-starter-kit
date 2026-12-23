<script setup lang="ts">
import type { User } from '@/types';
import LogoutButton from './LogoutButton.vue';
import UserAvatar from './UserAvatar.vue';
import UserSummary from './UserSummary.vue';

const props = defineProps<{
    user: User;
    open: boolean;
}>();

const emit = defineEmits<{
    'update:open': [value: boolean];
}>();
</script>

<template>
    <details
        class="dropdown dropdown-end hidden lg:inline-block"
        :open="props.open"
    >
        <summary
            class="btn h-auto gap-2 btn-ghost px-2"
            :aria-expanded="props.open"
            aria-controls="profile-menu"
            @click.prevent="emit('update:open', !props.open)"
        >
            <UserAvatar :user="user" size="sm" />
            <span class="max-w-32 truncate text-sm font-medium">
                {{ user.name }}
            </span>
            <svg
                class="size-4 transition-transform"
                :class="{ 'rotate-180': props.open }"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="m6 9 6 6 6-6" />
            </svg>
        </summary>

        <div
            id="profile-menu"
            class="dropdown-content mt-2 w-64 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
        >
            <UserSummary :user="user" />

            <div class="my-2 border-t border-base-300"></div>

            <div class="pt-1">
                <LogoutButton @navigate="emit('update:open', false)" />
            </div>
        </div>
    </details>
</template>
