<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import FrontNavLinks from '@/components/front-header/FrontNavLinks.vue';
import MobileMenu from '@/components/front-header/MobileMenu.vue';
import ProfileDropdown from '@/components/front-header/ProfileDropdown.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import { home, login } from '@/routes';

type DropdownName = 'mobile' | 'profile';

const homeUrl = home.url();
const loginUrl = login.url();

const page = usePage();

const appName = computed(() => page.props.name || 'Laravel');
const brandInitial = computed(
    () => appName.value.trim().charAt(0).toUpperCase() || 'L',
);
const user = computed(() => page.props.auth.user);
const currentPath = computed(() => page.url.split('?')[0]);

const openDropdown = ref<DropdownName | null>(null);
const headerElement = ref<HTMLElement | null>(null);

function setDropdownOpen(name: DropdownName, isOpen: boolean): void {
    openDropdown.value = isOpen ? name : null;
}

function closeDropdowns(): void {
    openDropdown.value = null;
}

function handlePointerDown(event: PointerEvent): void {
    if (
        headerElement.value &&
        event.target instanceof Node &&
        !headerElement.value.contains(event.target)
    ) {
        closeDropdowns();
    }
}

function handleKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        closeDropdowns();
    }
}

watch(currentPath, closeDropdowns);

onMounted(() => {
    document.addEventListener('pointerdown', handlePointerDown);
    document.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
    document.removeEventListener('pointerdown', handlePointerDown);
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <header
        ref="headerElement"
        class="sticky top-0 z-50 border-b border-base-300 bg-base-100/90 backdrop-blur"
    >
        <div class="navbar mx-auto min-h-16 max-w-6xl px-4">
            <div class="navbar-start gap-2">
                <Link
                    :href="homeUrl"
                    class="flex min-w-0 items-center gap-2.5 rounded-box px-1 py-1.5 font-semibold tracking-tight"
                    @click="closeDropdowns"
                >
                    <span
                        class="grid size-9 shrink-0 place-items-center rounded-box bg-primary text-sm font-bold text-primary-content shadow-sm"
                        aria-hidden="true"
                    >
                        {{ brandInitial }}
                    </span>
                    <span class="truncate text-base">{{ appName }}</span>
                </Link>

                <nav class="hidden lg:flex" aria-label="Navigasi utama">
                    <FrontNavLinks
                        :user="user"
                        horizontal
                        @navigate="closeDropdowns"
                    />
                </nav>
            </div>

            <div class="navbar-end gap-2">
                <ThemeToggle />

                <Link
                    v-if="!user"
                    :href="loginUrl"
                    class="btn hidden btn-primary btn-sm lg:inline-flex"
                    @click="closeDropdowns"
                >
                    Masuk
                </Link>

                <ProfileDropdown
                    v-if="user"
                    :user="user"
                    :open="openDropdown === 'profile'"
                    @update:open="setDropdownOpen('profile', $event)"
                />

                <MobileMenu
                    :user="user"
                    :open="openDropdown === 'mobile'"
                    @update:open="setDropdownOpen('mobile', $event)"
                />
            </div>
        </div>
    </header>
</template>
