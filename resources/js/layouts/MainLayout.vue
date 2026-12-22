<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { Menu, MapPin, Route, ParkingCircle, Lightbulb } from "@lucide/vue";
import { ref } from "vue";

const mobileMenuOpen = ref(false);

const navigation = [
    { name: "Routes", href: "/routes", icon: Route },
    { name: "Parkeren", href: "/parking", icon: ParkingCircle },
    { name: "Tips", href: "/tips", icon: Lightbulb },
];
</script>

<template>
    <div class="min-h-screen bg-slate-50">
        <header
            class="fixed inset-x-0 top-0 z-30 h-16 border-b border-slate-200 bg-background-dark text-primary"
        >
            <div class="flex h-full items-center px-4">
                <button
                    type="button"
                    class="mr-3 rounded-md p-2 lg:hidden"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="Navigation openen"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                >
                    <Menu class="size-5" />
                </button>

                <Link href="/" class="flex items-center gap-2 font-bold">
                    <span>FietsKompas</span>
                </Link>

                <nav class="ml-auto flex items-center gap-3">
                    <Link
                        href="/login"
                        class="rounded-md px-3 py-2 text-base font-medium hover:bg-slate-100"
                    >
                        NL
                    </Link>
                </nav>
            </div>
        </header>

        <aside
            class="fixed bottom-0 left-0 top-16 z-20 w-64 text-slate border-r border-slate-200 bg-secondary p-4 transition-transform lg:translate-x-0"
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <nav class="space-y-1">
                <h1 class="font-bold text-lg text-background-dark">Van</h1>
                <div
                    key="zoeken"
                    class="translate-x-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium bg-white hover:bg-slate-100 text-slate-200"
                >
                    <component Route class="size-5 text-slate-500" />
                    Zoeken...
                </div>
            </nav>
        </aside>

        <main class="pt-16 lg:pl-64">
            <div class="mx-auto max-w-6xl p-6 lg:p-10">
                <slot />
            </div>
        </main>
    </div>
</template>
