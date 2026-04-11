<script setup lang="ts">
import AppLayout from "@/layouts/app/AppSidebarLayout.vue";
import type { BreadcrumbItem } from "@/types";

const { breadcrumbs = [{ title: "Dashboard", href: "/dashboard" }] } = defineProps<{
  breadcrumbs?: BreadcrumbItem[];
}>();
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <template #header-title>
      <slot name="header-title" />
    </template>

    <slot />
  </AppLayout>
</template>
