<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import Map from '@/components/Map.vue';
import LocationFinder from '@/components/LocationFinder.vue';

import { Head } from '@inertiajs/vue3';
import { ChevronDown, LucideRefreshCw, Plus, Search } from '@lucide/vue';
import { ref } from 'vue';

type Place = { label: string; lat: number; lon: number };

const mobileMenuOpen = ref(false);
const departurePlace = ref<Place | null>(null);
const arrivalPlace = ref<Place | null>(null);

type RouteNode = {
    type: 'Feature';
    properties: {
        distance_meters: number;
    };
    geometry: {
        type: 'LineString';
        coordinates: [number, number][];
    };
};

const route = ref<RouteNode | null>(null);
const routeError = ref('');
const routeLoading = ref(false);

async function getRoute() {
    if (!departurePlace.value || !arrivalPlace.value) {
        routeError.value = 'Kies een vertreklocatie én aankomstlocatie';
        return;
    }

    routeError.value = '';
    routeLoading.value = true;
    route.value = null;

    try {
        const response = await fetch('/api/route', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN':
                    document.querySelector<HTMLMetaElement>(
                        'meta[name="csrf-token"]',
                    )?.content ?? '',
            },
            body: JSON.stringify({
                start: {
                    lat: departurePlace.value.lat,
                    lon: departurePlace.value.lon,
                },
                end: {
                    lat: arrivalPlace.value.lat,
                    lon: arrivalPlace.value.lon,
                },
            }),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message ?? 'Er is iets misgegaan');
        }

        route.value = data.route;
    } catch (error) {
        routeError.value =
            error instanceof Error ? error.message : 'Er is iets misgegaan';
    } finally {
        routeLoading.value = false;
    }
}
</script>

<template>
    <MainLayout
        :show-mobile-menu="true"
        :mobile-menu-open="mobileMenuOpen"
        @toggle-mobile-menu="mobileMenuOpen = !mobileMenuOpen"
    >
        <Head title="FietsKompas" />

        <aside
            class="text-slate fixed top-16 bottom-0 left-0 z-20 w-64 border-r border-slate-200 bg-secondary p-4 transition-transform lg:translate-x-0"
            :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <nav class="space-y-2">
                <h1 class="text-lg font-bold text-background-dark">Van</h1>
                <LocationFinder
                    id="departure"
                    label="Vertreklocatie"
                    @select="departurePlace = $event"
                />

                <h1 class="inline-flex items-center gap-2 text-background-dark">
                    <Plus
                        class="size-5 shrink-0 text-slate-500"
                        aria-hidden="true"
                    />
                    Via-punt toevoegen
                </h1>
                <h1 class="text-lg font-bold text-background-dark">Naar</h1>
                <LocationFinder
                    id="arrival"
                    label="Aankomstlocatie"
                    @select="arrivalPlace = $event"
                />
                <h1 class="text-lg font-medium text-background-dark">
                    Extra opties
                </h1>
                <label for="algorithm" class="sr-only">Route-algoritme</label>
                <div
                    class="flex items-center gap-3 rounded-lg bg-white px-3 py-2"
                >
                    <select
                        id="algorithm"
                        class="min-w-0 flex-1 appearance-none bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-500"
                    >
                        <option value="">Snelste route</option>
                    </select>
                    <ChevronDown
                        class="size-5 shrink-0 text-slate-500"
                        aria-hidden="true"
                    />
                </div>
                <label for="type" class="sr-only">Routetype</label>
                <div
                    class="flex items-center gap-3 rounded-lg bg-background-dark px-3 py-2"
                >
                    <LucideRefreshCw
                        class="size-5 shrink-0 text-primary"
                        aria-hidden="true"
                    />
                    <button
                        id="type"
                        class="min-w-0 flex-1 appearance-none bg-transparent text-left text-sm text-primary outline-none"
                    >
                        Retourrit
                    </button>
                </div>
                <h1 class="inline-flex items-center gap-2 text-background-dark">
                    18 km/u
                </h1>
                <!-- TODO: dynamic slider colour -->
                <label for="speed" class="sr-only">Fietssnelheid</label>
                <input
                    type="range"
                    min="4"
                    max="25"
                    value="18"
                    class="h-2 w-full cursor-pointer appearance-none rounded-full bg-gray-700 [&::-moz-range-thumb]:h-5 [&::-moz-range-thumb]:w-5 [&::-moz-range-thumb]:rounded-full [&::-moz-range-thumb]:border-2 [&::-moz-range-thumb]:border-black [&::-moz-range-thumb]:bg-white [&::-webkit-slider-thumb]:h-5 [&::-webkit-slider-thumb]:w-5 [&::-webkit-slider-thumb]:appearance-none [&::-webkit-slider-thumb]:rounded-full [&::-webkit-slider-thumb]:bg-white"
                    id="speed"
                />
                <h1 class="inline-flex items-center gap-2 text-muted">
                    Een gemiddelde fietser
                </h1>
                <label for="search" class="sr-only">Zoek een route</label>
                <div
                    class="flex items-center gap-3 rounded-lg bg-primary px-3 py-2"
                >
                    <button
                        id="search"
                        type="button"
                        :disabled="routeLoading"
                        class="min-w-0 flex-1 appearance-none bg-transparent text-xl font-bold text-background-dark outline-none"
                        @click="getRoute"
                    >
                        {{ routeLoading ? 'bezig...' : 'zoek' }}
                    </button>

                    <p
                        v-if="routeError"
                        class="text-sm text-red-700"
                        role="alert"
                    >
                        {{ routeError }}
                    </p>
                </div>
            </nav>
        </aside>

        <section class="h-[calc(100dvh-4rem)]">
            <Map :start="departurePlace" :end="arrivalPlace" :route="route" />
        </section>
    </MainLayout>
</template>
