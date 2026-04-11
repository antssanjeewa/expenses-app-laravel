<script setup lang="ts">
import { Head } from "@inertiajs/vue3";
import { ArrowDownCircle, ArrowUpCircle, Wallet } from "lucide-vue-next";

import type { DashboardFilters, DashboardStats } from "@/types/pages";
import PeriodNavigation from "@/components/PeriodNavigation.vue";
import StatCard from "@/components/StatCard.vue";
import ChartSection from "./ChartSection.vue";

import { usePeriodNavigation } from "@/composables/usePeriodNavigation";

interface Props {
  stats: DashboardStats;
  filters: DashboardFilters;
}
const props = defineProps<Props>();

const { period, setPeriod, movePeriod, displayLabel } = usePeriodNavigation(
  props.filters.date,
  props.filters.period
);
</script>
<template>
  <Head title="Expense Dashboard" />

  <div class="animate-in space-y-8 px-6 py-8 duration-700 fade-in">
    <!-- Header Section -->
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
      <div>
        <h1
          class="bg-gradient-to-r from-indigo-500 to-purple-500 bg-clip-text text-3xl font-bold tracking-tight text-foreground text-transparent"
        >
          Financial Overview
        </h1>
        <p class="mt-1 text-muted-foreground">
          Track your spending and manage your budget efficiently.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <PeriodNavigation
          :period="period"
          :display-label="displayLabel"
          :on-period-change="setPeriod"
          :on-navigate="(direction) => movePeriod(direction, 'dashboard')"
        />
      </div>
    </div>

    <!-- Summary Cards -->
    <div v-if="stats" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
      <StatCard
        title="Total Balance"
        :value="stats.totalBalance"
        subtitle="Combined across accounts"
        :icon="Wallet"
        color="indigo"
      />

      <StatCard
        title="Cash In Hand"
        :value="stats.cashBalance"
        subtitle="Available cash"
        :icon="Wallet"
        color="amber"
      />

      <StatCard
        title="Total Spent"
        :value="stats.totalSpent"
        :subtitle="`vs ${period} ago`"
        :icon="ArrowDownCircle"
        color="red"
        :change="stats.comparisons.spentDiff"
      />

      <StatCard
        title="Total Income"
        :value="stats.totalIncome"
        :subtitle="`vs ${period} ago`"
        :icon="ArrowUpCircle"
        color="emerald"
        :change="stats.comparisons.incomeDiff"
      />
    </div>

    <!-- Main Content -->
    <ChartSection v-if="stats" :stats="stats" />
  </div>
</template>
<style scoped>
/* Custom scrollbar for premium look */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}
::-webkit-scrollbar-track {
  background: transparent;
}
::-webkit-scrollbar-thumb {
  background: rgba(99, 102, 241, 0.1);
  border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
  background: rgba(99, 102, 241, 0.2);
}
</style>
