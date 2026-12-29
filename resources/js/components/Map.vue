<script setup lang="ts">
import type * as Leaflet from 'leaflet';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import 'leaflet/dist/leaflet.css';

const mapElement = ref<HTMLDivElement | null>(null);
let map: Leaflet.Map | null = null;

onMounted(async () => {
    if (!mapElement.value) return;

    const L = await import('leaflet');

    map = L.map(mapElement.value).setView([52.0907, 5.1214], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
});

onBeforeUnmount(() => {
    map?.remove();
    map = null;
});
</script>

<template>
    <div ref="mapElement" class="h-full w-full" aria-label="Kaart" />
</template>
