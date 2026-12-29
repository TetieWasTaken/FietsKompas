<script setup lang="ts">
import * as L from 'leaflet';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import 'leaflet/dist/leaflet.css';

const mapElement = ref<HTMLDivElement | null>(null);
let map: L.Map | null = null;

onMounted(() => {
    if (!mapElement.value) return;

    map = L.map(mapElement.value).setView([52.0907, 5.1214], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
});

onBeforeUnmount(() => {
    map?.remove();
});
</script>

<template>
    <div ref="mapElement" class="h-full w-full" aria-label="Kaart" />
</template>
