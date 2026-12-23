<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

type ThemePreference = 'light' | 'dark' | 'system';
type ResolvedTheme = 'light' | 'dark';
type ThemeIcon = 'sun' | 'moon' | 'system';

type ThemeOption = {
    value: ThemePreference;
    label: string;
    icon: ThemeIcon;
};

const STORAGE_KEY = 'theme';

const themeOptions: ThemeOption[] = [
    { value: 'light', label: 'Terang', icon: 'sun' },
    { value: 'dark', label: 'Gelap', icon: 'moon' },
    { value: 'system', label: 'Sistem', icon: 'system' },
];

const isClient = typeof window !== 'undefined';
const preference = ref<ThemePreference>(
    isClient ? readStoredPreference() : 'system',
);
const systemPrefersDark = ref(
    isClient && window.matchMedia('(prefers-color-scheme: dark)').matches,
);
const isOpen = ref(false);
const rootElement = ref<HTMLElement | null>(null);
const triggerElement = ref<HTMLButtonElement | null>(null);

let colorSchemeQuery: MediaQueryList | null = null;

const activeOption = computed(
    () =>
        themeOptions.find((option) => option.value === preference.value) ??
        themeOptions[2],
);

function isThemePreference(value: string | null): value is ThemePreference {
    return value === 'light' || value === 'dark' || value === 'system';
}

function resolveTheme(value: ThemePreference): ResolvedTheme {
    if (value === 'system') {
        return systemPrefersDark.value ? 'dark' : 'light';
    }

    return value;
}

function applyTheme(): void {
    const resolvedTheme = resolveTheme(preference.value);
    document.documentElement.dataset.theme = resolvedTheme;
    document.documentElement.classList.toggle('dark', resolvedTheme === 'dark');
}

function readStoredPreference(): ThemePreference {
    try {
        const stored = window.localStorage.getItem(STORAGE_KEY);

        return isThemePreference(stored) ? stored : 'system';
    } catch {
        return 'system';
    }
}

function storePreference(value: ThemePreference): void {
    try {
        window.localStorage.setItem(STORAGE_KEY, value);
    } catch {
        // Abaikan jika localStorage tidak tersedia (mis. mode privat).
    }
}

function selectTheme(value: ThemePreference): void {
    preference.value = value;
    storePreference(value);
    applyTheme();
    isOpen.value = false;
}

function handleSystemThemeChange(event: MediaQueryListEvent): void {
    systemPrefersDark.value = event.matches;

    if (preference.value === 'system') {
        applyTheme();
    }
}

function handleStorage(event: StorageEvent): void {
    if (event.key !== STORAGE_KEY) {
        return;
    }

    preference.value = isThemePreference(event.newValue)
        ? event.newValue
        : 'system';
    applyTheme();
}

function handlePointerDown(event: PointerEvent): void {
    if (
        rootElement.value &&
        event.target instanceof Node &&
        !rootElement.value.contains(event.target)
    ) {
        isOpen.value = false;
    }
}

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
        triggerElement.value?.focus();
    }
}

onMounted(() => {
    colorSchemeQuery = window.matchMedia('(prefers-color-scheme: dark)');
    systemPrefersDark.value = colorSchemeQuery.matches;
    preference.value = readStoredPreference();
    applyTheme();

    colorSchemeQuery.addEventListener('change', handleSystemThemeChange);
    document.addEventListener('pointerdown', handlePointerDown);
    document.addEventListener('keydown', handleKeydown);
    window.addEventListener('storage', handleStorage);
});

onBeforeUnmount(() => {
    colorSchemeQuery?.removeEventListener('change', handleSystemThemeChange);
    document.removeEventListener('pointerdown', handlePointerDown);
    document.removeEventListener('keydown', handleKeydown);
    window.removeEventListener('storage', handleStorage);
});
</script>

<template>
    <div
        ref="rootElement"
        class="dropdown dropdown-end"
        :class="{ 'dropdown-open': isOpen }"
    >
        <button
            ref="triggerElement"
            type="button"
            class="btn btn-square btn-ghost btn-sm"
            :aria-label="`Ganti tema (saat ini: ${activeOption.label})`"
            :title="`Tema: ${activeOption.label}`"
            aria-haspopup="menu"
            aria-controls="theme-menu"
            :aria-expanded="isOpen"
            @click="isOpen = !isOpen"
        >
            <svg
                v-if="activeOption.icon === 'sun'"
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <circle cx="12" cy="12" r="4" />
                <path
                    d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"
                />
            </svg>

            <svg
                v-else-if="activeOption.icon === 'moon'"
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
            </svg>

            <svg
                v-else
                class="size-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <rect x="2" y="3" width="20" height="14" rx="2" />
                <path d="M8 21h8m-4-4v4" />
            </svg>
        </button>

        <div
            v-if="isOpen"
            id="theme-menu"
            role="menu"
            aria-label="Pilih tema"
            class="dropdown-content z-50 mt-2 w-44 rounded-box border border-base-300 bg-base-100 p-2 shadow-lg"
        >
            <button
                v-for="option in themeOptions"
                :key="option.value"
                type="button"
                role="menuitemradio"
                :aria-checked="preference === option.value"
                class="flex w-full items-center gap-2.5 rounded-field px-2.5 py-2 text-left text-sm transition-colors hover:bg-base-200 focus-visible:bg-base-200 focus-visible:outline-none"
                :class="{
                    'bg-base-200 font-medium': preference === option.value,
                }"
                @click="selectTheme(option.value)"
            >
                <svg
                    v-if="option.icon === 'sun'"
                    class="size-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="12" r="4" />
                    <path
                        d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32 1.41-1.41"
                    />
                </svg>

                <svg
                    v-else-if="option.icon === 'moon'"
                    class="size-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                </svg>

                <svg
                    v-else
                    class="size-4 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <rect x="2" y="3" width="20" height="14" rx="2" />
                    <path d="M8 21h8m-4-4v4" />
                </svg>

                <span class="flex-1">{{ option.label }}</span>

                <svg
                    v-if="preference === option.value"
                    class="size-4 shrink-0 text-primary"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="m5 12 5 5L20 7" />
                </svg>
            </button>
        </div>
    </div>
</template>
