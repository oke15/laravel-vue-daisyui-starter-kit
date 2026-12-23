<script setup lang="ts">
import FrontHeader from '@/components/FrontHeader.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-base-100 text-base-content">
        <FrontHeader />

        <main class="flex flex-1 flex-col">
            <slot />
        </main>
    </div>
</template>
