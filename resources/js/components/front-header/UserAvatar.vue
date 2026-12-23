<script setup lang="ts">
import { computed } from 'vue';
import { cn } from '@/lib/utils';
import type { User } from '@/types';

const props = withDefaults(
    defineProps<{
        user: User;
        size?: 'sm' | 'md';
    }>(),
    {
        size: 'md',
    },
);

const initials = computed(() =>
    props.user.name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((part) => part.charAt(0).toUpperCase())
        .join(''),
);

const sizeClasses = computed(() =>
    props.size === 'sm'
        ? 'size-8 text-xs font-semibold'
        : 'size-10 text-sm font-semibold',
);
</script>

<template>
    <span
        :class="
            cn(
                'grid shrink-0 place-items-center rounded-full bg-primary text-primary-content',
                sizeClasses,
            )
        "
        aria-hidden="true"
    >
        {{ initials }}
    </span>
</template>
