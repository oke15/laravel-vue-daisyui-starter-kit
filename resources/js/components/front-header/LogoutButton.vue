<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { logout } from '@/routes';

const emit = defineEmits<{
    navigate: [];
}>();

const logoutForm = logout.form();
</script>

<template>
    <Form v-bind="logoutForm" #default="{ processing }">
        <button
            type="submit"
            class="btn w-full justify-start gap-2 btn-ghost text-error btn-sm"
            :disabled="processing"
            @click="emit('navigate')"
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
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <path d="m16 17 5-5-5-5" />
                <path d="M21 12H9" />
            </svg>
            {{ processing ? 'Keluar...' : 'Keluar' }}
        </button>
    </Form>
</template>
