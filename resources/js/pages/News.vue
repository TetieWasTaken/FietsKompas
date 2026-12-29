<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';

import { Head } from '@inertiajs/vue3';
</script>

<template>
    <MainLayout>
        <Head title="FietsKompas" />

        <section class="grid gap-8 lg:grid-cols-[1fr_18rem]">
            <div>
                <h1 class="text-4xl font-bold tracking-tight">Tydelijk</h1>
            </div>
        </section>
    </MainLayout>
</template>
