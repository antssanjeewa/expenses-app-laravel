<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { FileChartPie } from 'lucide-vue-next';
import AppLayout from '@/layouts/AppLayout.vue';

defineOptions({
    layout: AppLayout,
});
</script>

<template>
    <Head title="Reports" />

    <div class="px-6 py-8 animate-in fade-in duration-700">
        <div class="flex flex-col items-center justify-center min-h-[60vh] text-center space-y-4">
            <div class="p-6 bg-indigo-500/10 rounded-full text-indigo-500">
                <FileChartPie class="w-16 h-16" />
            </div>
            <h1 class="text-3xl font-bold tracking-tight">Financial Reports</h1>
            <p class="text-muted-foreground max-w-md">Detailed financial reporting and exporting tools are coming soon to help you gain deeper insights.</p>
        </div>
    </div>
</template>
