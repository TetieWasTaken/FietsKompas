<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import { Menu, Route, Search, Info, Newspaper, Plus, ChevronDown, LucideRefreshCw } from "@lucide/vue";
import { ref } from "vue";

const mobileMenuOpen = ref(false);

const navigation = [
    { name: "Fietsnieuws", href: "/nieuws", icon: Newspaper },
    { name: "Fietsroutes", href: "/routes", icon: Route },
    { name: "Over", href: "/over", icon: Info },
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
                        <component :is="item.icon" class="size-4" aria-hidden="true" />
                        {{ item.name }}
                    </Link>
                </nav>

                <nav class="ml-auto flex items-center gap-3">
                    <div
                        class="flex rounded-md px-3 py-2 text-base font-medium cursor-pointer"
                    >
                        <h1 class="font-extrabold">NL</h1>
                        <ChevronDown class="size-6 shrink-0" aria-hidden="true" />
                    </div>
                </nav>
            </div>
        </header>

        <aside
            class="fixed bottom-0 left-0 top-16 z-20 w-64 text-slate border-r border-slate-200 bg-secondary p-4 transition-transform lg:translate-x-0"
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <nav class="space-y-2">
                <h1 class="font-bold text-lg text-background-dark">Van</h1>
                <label for="departure" class="sr-only">Vertreklocatie</label>
                <div class="flex items-center gap-3 rounded-lg bg-white px-3 py-2">
                    <Search class="size-5 shrink-0 text-slate-500" aria-hidden="true" />
                    <input
                        id="departure"
                        type="text"
                        placeholder="Zoeken..."
                        class="min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-500"
                    />
                </div>
                <h1 className="inline-flex items-center gap-2 text-background-dark">
                    <Plus className="size-5 shrink-0 text-slate-500" aria-hidden="true" />
                    Via-punt toevoegen
                </h1>
                <h1 class="font-bold text-lg text-background-dark">Naar</h1>
                <label for="arrival" class="sr-only">Aankomstlocatie</label>
                <div class="flex items-center gap-3 rounded-lg bg-white px-3 py-2">
                    <Search class="size-5 shrink-0 text-slate-500" aria-hidden="true" />
                    <input
                        id="arrival"
                        type="text"
                        placeholder="Zoeken..."
                        class="min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-500"
                    />
                </div>
                <h1 class="font-medium text-lg text-background-dark">Extra opties</h1>
                <label for="algorithm" class="sr-only">Route-algoritme</label>
                <div class="flex items-center gap-3 rounded-lg bg-white px-3 py-2">
                    <select
                        id="algorithm"
                        class="min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-500 appearance-none"
                    >
                        <option value="">Snelste route</option>
                    </select>
                    <ChevronDown class="size-5 shrink-0 text-slate-500" aria-hidden="true" />
                </div>
                <label for="type" class="sr-only">Routetype</label>
                <div class="flex items-center gap-3 rounded-lg bg-background-dark px-3 py-2">
                    <LucideRefreshCw class="size-5 shrink-0 text-primary" aria-hidden="true" />
                    <button
                        id="type"
                        class="min-w-0 flex-1 bg-transparent text-left text-sm text-primary outline-none appearance-none"
                    >
                        Retourrit
                    </button>
                </div>
                <h1 className="inline-flex items-center gap-2 text-background-dark">
                    18 km/u
                </h1>
                <!-- TODO: dynamic slider colour -->
                <label for="speed" class="sr-only">Fietssnelheid</label>
                <input type="range" min="4" max="25" value="18" class="w-full h-2 appearance-none rounded-full bg-gray-700 cursor-pointer [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white
 [&::-moz-range-thumb]:h-5 [&::-moz-range-thumb]:w-5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-black [&::-moz-range-thumb]:bg-white
" id="speed">
                <h1 className="inline-flex items-center gap-2 text-muted">
                    Een gemiddelde fietser
                </h1>
                <label for="search" class="sr-only">Zoek een route</label>
                <div class="flex items-center gap-3 rounded-lg bg-primary px-3 py-2">
                    <button
                        id="search"
                        class="min-w-0 flex-1 bg-transparent text-xl font-bold text-background-dark outline-none appearance-none"
                    >
                        zoek
                    </button>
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
