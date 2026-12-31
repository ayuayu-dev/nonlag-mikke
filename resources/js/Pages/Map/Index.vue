<script setup lang="ts">
import { onMounted, onBeforeUnmount, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

// Vite環境でデフォルトのピン画像が404になるのを防ぐ設定
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

delete (L.Icon.Default.prototype as { _getIconUrl?: unknown })._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

interface Building {
    id: number;
    name: string;
    address_line: string;
    latitude: string; // decimalはJSONで文字列として来ることが多い
    longitude: string;
}

const props = defineProps<{
    buildings: Building[];
}>();

const mapContainer = ref<HTMLElement | null>(null);
let map: L.Map | null = null;

onMounted(() => {
    if (!mapContainer.value) return;

    // 初期中心：桜木町駅周辺（ズームレベル16）
    map = L.map(mapContainer.value).setView([35.4508, 139.6311], 16);

    // OpenStreetMap のタイルを表示
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    // 渡された建物をループしてピンを立てる
    props.buildings.forEach((building) => {
        const lat = Number(building.latitude);
        const lng = Number(building.longitude);

        L.marker([lat, lng])
            .addTo(map!)
            .bindPopup(
                `<div class="text-sm">
                    <p class="font-bold">${building.name}</p>
                    <p class="text-gray-600">${building.address_line}</p>
                </div>`
            );
    });
});

onBeforeUnmount(() => {
    // ページ遷移時のメモリリーク防止
    map?.remove();
    map = null;
});
</script>

<template>
    <Head title="配線マップ | のんらぐみっけ！" />

    <div class="p-4">
        <h1 class="mb-3 text-xl font-bold">
            桜木町駅周辺の配線マップ（{{ buildings.length }}件）
        </h1>

        <!-- 地図コンテナは高さ指定が必須 -->
        <div
            ref="mapContainer"
            class="h-[75vh] w-full rounded-lg border border-gray-300 shadow"
        ></div>
    </div>
</template>