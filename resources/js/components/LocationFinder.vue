<script setup lang="ts">
import { onBeforeUnmount, ref } from 'vue';
import { Search } from '@lucide/vue';

type Place = {
    label: string;
    lat: number;
    lon: number;
};

type PhotonFeature = {
    geometry?: { coordinates?: [number, number] };
    properties?: {
        name?: string;
        street?: string;
        housenumber?: string;
        postcode?: string;
        city?: string;
        country?: string;
    };
};

const props = defineProps<{
    id: string;
    label: string;
    placeholder?: string;
}>();

const emit = defineEmits<{
    select: [place: Place | null];
}>();

const query = ref('');
const suggestions = ref<Place[]>([]);
const loading = ref(false);
const errorMessage = ref('');

let debounceTimer: number | undefined;
let controller: AbortController | undefined;

function handleInput(event: Event) {
    query.value = (event.target as HTMLInputElement).value;
    emit('select', null);
    suggestions.value = [];
    errorMessage.value = '';

    window.clearTimeout(debounceTimer);
    controller?.abort();
    controller = undefined;
    loading.value = false;

    const text = query.value.trim();
    if (text.length < 3) return;

    debounceTimer = window.setTimeout(() => {
        void searchPlaces(text);
    }, 300);
}

async function searchPlaces(text: string) {
    const request = new AbortController();
    controller = request;
    loading.value = true;

    try {
        const params = new URLSearchParams({
            q: text,
            limit: '5',
            lat: '52.109',
            lon: '5.1810',
        });
        const response = await fetch(
            `https://photon.komoot.io/api/?${params}`,
            { signal: request.signal },
        );

        if (!response.ok) {
            throw new Error(`Place search failed: ${response.status}`);
        }

        const data = (await response.json()) as {
            features?: PhotonFeature[];
        };

        suggestions.value = (data.features ?? []).flatMap((feature) => {
            const properties = feature.properties;
            const coordinates = feature.geometry?.coordinates;

            if (!properties || !coordinates) return [];

            const street = [properties.street, properties.housenumber]
                .filter(Boolean)
                .join(' ');
            const label = [
                properties.name,
                street,
                properties.postcode,
                properties.city,
                properties.country,
            ]
                .filter(Boolean)
                .join(', ');

            if (!label) return [];

            return [{ label, lat: coordinates[1], lon: coordinates[0] }];
        });
    } catch {
        if (!request.signal.aborted) {
            errorMessage.value = 'Er is iets misgegaan. Probeer het opnieuw.';
        }
    } finally {
        if (controller === request) {
            loading.value = false;
        }
    }
}

function selectPlace(place: Place) {
    window.clearTimeout(debounceTimer);
    controller?.abort();
    controller = undefined;
    loading.value = false;

    query.value = place.label;
    suggestions.value = [];
    emit('select', place);
}

onBeforeUnmount(() => {
    window.clearTimeout(debounceTimer);
    controller?.abort();
});
</script>

<template>
    <div class="relative">
        <!-- TODO: make label short -->
        <label :for="id" class="sr-only">{{ label }}</label>

        <div class="flex items-center gap-3 rounded-lg bg-white px-3 py-2">
            <Search class="size-5 shrink-0 text-slate-500" aria-hidden="true" />
            <input
                :id="id"
                :value="query"
                type="text"
                :placeholder="placeholder ?? 'Zoeken...'"
                :aria-expanded="suggestions.length > 0"
                :aria-controls="`${id}-suggestions`"
                autocomplete="off"
                class="min-w-0 flex-1 bg-transparent text-sm text-slate-900 outline-none placeholder:text-slate-500"
                @input="handleInput"
            />
        </div>

        <ul
            v-if="suggestions.length"
            :id="`${id}-suggestions`"
            class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-lg border bg-white shadow-lg"
        >
            <li v-for="place in suggestions" :key="`${place.lat},${place.lon}`">
                <button
                    type="button"
                    class="w-full px-3 py-2 text-left text-sm text-slate-900 hover:bg-slate-100"
                    @click="selectPlace(place)"
                >
                    {{ place.label }}
                </button>
            </li>
        </ul>

        <p v-if="loading" class="mt-1 text-sm text-slate-600" role="status">
            Zoeken...
        </p>
        <p v-if="errorMessage" class="mt-1 text-sm text-red-700" role="alert">
            {{ errorMessage }}
        </p>
        <p
            v-if="
                !loading &&
                query.trim().length >= 3 &&
                !suggestions.length &&
                !errorMessage
            "
            class="mt-1 text-sm text-slate-600"
        >
            Geen resultaten gevonden.
        </p>
    </div>
</template>
