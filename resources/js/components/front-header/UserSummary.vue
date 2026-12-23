<script setup lang="ts">
import { computed } from 'vue';
import { getRoleLabel } from '@/lib/roles';
import type { User } from '@/types';
import UserAvatar from './UserAvatar.vue';

const props = defineProps<{
    user: User;
}>();

const roleLabel = computed(() => getRoleLabel(props.user.role));
</script>

<template>
    <div class="flex items-center gap-3 px-2 py-1.5">
        <UserAvatar :user="user" />
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold">
                {{ user.name }}
            </p>
            <p class="truncate text-xs text-base-content/60">
                {{ user.email }}
            </p>
            <span class="mt-1.5 badge badge-sm badge-primary">
                {{ roleLabel }}
            </span>
        </div>
    </div>
</template>
