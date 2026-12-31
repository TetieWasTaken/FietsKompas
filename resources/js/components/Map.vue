<script setup lang="ts">
import type * as Leaflet from 'leaflet';
import { onBeforeUnmount, onMounted, watch, ref } from 'vue';
import 'leaflet/dist/leaflet.css';

type Place = { label: string; lat: number; lon: number };

type RouteNode = {
    type: 'Feature';
    properties: Record<string, unknown>;
    geometry: {
        type: 'LineString';
        coordinates: [number, number][];
    };
};

const props = defineProps<{
    start: Place | null;
    end: Place | null;
    route: RouteNode | null;
}>();

let routeLayer: Leaflet.GeoJSON | null = null;

const mapElement = ref<HTMLDivElement | null>(null);
let map: Leaflet.Map | null = null;

let L: typeof import('leaflet') | null = null;
let markers: Leaflet.LayerGroup | null = null;

function updateMarkers() {
    if (!L || !markers) return;

    markers.clearLayers();

    if (props.start) {
        L.circleMarker([props.start.lat, props.start.lon], {
            radius: 9,
            color: '#b91c1c',
            fillColor: '#ef4444',
            fillOpacity: 1,
        })
            .bindTooltip('Vertreklocatie')
            .addTo(markers);
    }

    if (props.end) {
        L.circleMarker([props.end.lat, props.end.lon], {
            radius: 9,
            color: '#15803d',
            fillColor: '#22c55e',
            fillOpacity: 1,
        })
            .bindTooltip('Aankomstlocatie')
            .addTo(markers);
    }
}

function updateRoute() {
    if (!L || !map || !routeLayer) return;

    routeLayer.clearLayers();

    if (!props.route) return;

    routeLayer.addData(props.route);

    const bounds = routeLayer.getBounds();

    if (bounds.isValid()) {
        map.fitBounds(bounds, { padding: [30, 30] });
    }
}

onMounted(async () => {
    if (!mapElement.value) return;

    L = await import('leaflet');

    map = L.map(mapElement.value).setView([52.0907, 5.1214], 12);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    markers = L.layerGroup().addTo(map);
    updateMarkers();

    routeLayer = L.geoJSON(undefined, {
        style: {
            color: '#2563eb',
            weight: 5,
            opacity: 0.9,
        },
    }).addTo(map);
    updateRoute();
});

onBeforeUnmount(() => {
    map?.remove();
    map = null;
});

watch(() => [props.start, props.end], updateMarkers, { deep: true });
watch(() => props.route, updateRoute, { deep: true });
</script>

<template>
    <div ref="mapElement" class="h-full w-full" aria-label="Kaart" />
</template>
