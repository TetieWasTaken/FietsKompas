<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Menu, Route, Info, Newspaper, ChevronDown } from '@lucide/vue';

defineProps<{
    showMobileMenu?: boolean;
    mobileMenuOpen?: boolean;
}>();

const emit = defineEmits<{
    (e: 'toggle-mobile-menu'): void;
}>();

const navigation = [
    { name: 'Fietsnieuws', href: '/nieuws', icon: Newspaper },
    { name: 'Fietsroutes', href: '/routes', icon: Route },
    { name: 'Over', href: '/over', icon: Info },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <header
            class="fixed inset-x-0 top-0 z-30 h-16 border-b border-slate-200 bg-background-dark text-primary"
        >
            <div class="flex h-full items-center px-4">
                <button
                    v-if="showMobileMenu"
                    type="button"
                    class="mr-3 rounded-md p-2 lg:hidden"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Navigatie openen"
                    @click="emit('toggle-mobile-menu')"
                >
                    <Menu class="size-5" />
                </button>

                <Link href="/" class="flex items-center gap-2 font-bold">
                    <span class="text-3xl">FietsKompas</span>
                </Link>

                <nav
                    class="absolute left-1/2 hidden -translate-x-1/2 items-center rounded-lg bg-primary p-1 md:flex"
                    aria-label="Hoofdnavigatie"
                >
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="item.href"
                        class="flex items-center gap-2 rounded-md px-4 py-2 text-sm font-semibold text-background-dark hover:bg-white/20"
                    >
                        <component
                            :is="item.icon"
                            class="size-4"
                            aria-hidden="true"
                        />
                        {{ item.name }}
                    </Link>
                </nav>

                <nav class="ml-auto flex items-center gap-3">
                    <div
                        class="flex cursor-pointer rounded-md px-3 py-2 text-base font-medium"
                    >
                        <h1 class="font-extrabold">NL</h1>
                        <ChevronDown
                            class="size-6 shrink-0"
                            aria-hidden="true"
                        />
                    </div>
                </nav>
            </div>
        </header>

        <main class="pt-16 lg:pl-64">
            <div class="mx-auto max-w-6xl p-6 lg:p-10">
                <slot />
            </div>
        </main>
    </div>
</template>
