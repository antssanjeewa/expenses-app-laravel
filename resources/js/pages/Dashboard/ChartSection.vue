<script setup lang="ts">
import { ArrowUpDown, Filter, TrendingUp } from "lucide-vue-next";
import { Bar, Line, Pie } from "vue-chartjs";
import {
  Chart as ChartJS,
  Title,
  Tooltip,
  Legend,
  ArcElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Filler,
} from "chart.js";

import ChartContainer from "./ChartContainer.vue";
import { useChartConfig } from "@/composables/useChartConfig";
import { computed } from "vue";
import type { DashboardStats } from "@/types/pages";

const props = defineProps<{
  stats: DashboardStats;
}>();

const { barOptions, lineOptions, pieOptions } = useChartConfig();

ChartJS.register(
  Title,
  Tooltip,
  Legend,
  ArcElement,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Filler
);

// Chart data
const categoryChartData = computed(() => ({
  labels: props.stats.categoryBreakdown.map((c) => c.name),
  datasets: [
    {
      backgroundColor: [
        "#6366f1",
        "#8b5cf6",
        "#ec4899",
        "#f43f5e",
        "#f59e0b",
        "#10b981",
        "#06b6d4",
        "#3b82f6",
      ],
      data: props.stats.categoryBreakdown.map((c) => c.total),
      borderWidth: 0,
    },
  ],
}));

const accountChartData = computed(() => ({
  labels: props.stats.accountMetrics.map((a) => a.name),
  datasets: [
    {
      label: "Income",
      backgroundColor: "#10b981",
      data: props.stats.accountMetrics.map((a) => a.income),
      borderRadius: 6,
    },
    {
      label: "Expense",
      backgroundColor: "#f43f5e",
      data: props.stats.accountMetrics.map((a) => a.expense),
      borderRadius: 6,
    },
  ],
}));

const lineChartData = computed(() => ({
  labels: props.stats.dailyTrends.map((t) => {
    const d = new Date(t.date);

    return d.toLocaleDateString("en-US", {
      month: "short",
      day: "numeric",
    });
  }),
  datasets: [
    {
      label: "Daily Spending",
      backgroundColor: "rgba(99, 102, 241, 0.1)",
      borderColor: "#6366f1",
      data: props.stats.dailyTrends.map((t) => t.expense),
      fill: true,
      tension: 0.4,
      pointBackgroundColor: "#6366f1",
    },
  ],
}));
</script>

<template>
  <div
    v-if="stats && stats.categoryBreakdown && stats.accountMetrics && stats.dailyTrends"
    class="grid grid-cols-1 gap-8 lg:grid-cols-2"
  >
    <ChartContainer class="lg:col-span-2">
      <template #header>
        <TrendingUp class="h-5 w-5 text-indigo-500" />
        Daily Spending
      </template>
      <Line :data="lineChartData" :options="lineOptions" />
    </ChartContainer>

    <ChartContainer>
      <template #header>
        <ArrowUpDown class="h-5 w-5 text-emerald-500" />
        Account Performance
      </template>

      <Bar :data="accountChartData" :options="barOptions" />
    </ChartContainer>

    <ChartContainer>
      <template #header>
        <Filter class="h-5 w-5 text-purple-500" />
        By Category
      </template>
      <Pie :data="categoryChartData" :options="pieOptions" />
    </ChartContainer>
  </div>
</template>
