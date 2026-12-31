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
            pane: 'markerPane',
            radius: 9,
            color: '#f7f3ee',
            fillColor: '#1f2937',
            fillOpacity: 1,
        })
            .bindTooltip('Vertreklocatie')
            .addTo(markers);

        L.circleMarker([props.start.lat, props.start.lon], {
            pane: 'markerPane',
            radius: 2,
            stroke: false,
            fillColor: '#f7f3ee',
            fillOpacity: 1,
            interactive: false,
        }).addTo(markers);
    }

    if (props.end) {
        L.circleMarker([props.end.lat, props.end.lon], {
            pane: 'markerPane',
            radius: 9,
            color: '#f7f3ee',
            fillColor: '#C74079',
            fillOpacity: 1,
        })
            .bindTooltip('Aankomstlocatie')
            .addTo(markers);

        L.circleMarker([props.end.lat, props.end.lon], {
            pane: 'markerPane',
            radius: 2,
            stroke: false,
            fillColor: '#f7f3ee',
            fillOpacity: 1,
            interactive: false,
        }).addTo(markers);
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

    map.createPane('routePane');
    map.getPane('routePane')!.style.zIndex = '405';

    map.createPane('markerPane');
    map.getPane('markerPane')!.style.zIndex = '410';

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);

    routeLayer = L.geoJSON(undefined, {
        pane: 'routePane',
        style: {
            color: '#C74079',
            weight: 5,
            opacity: 0.9,
        },
    }).addTo(map);

    markers = L.layerGroup().addTo(map);

    updateRoute();
    updateMarkers();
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
