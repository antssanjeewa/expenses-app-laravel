<script setup lang="ts">
import { ChevronLeft, ChevronRight } from "lucide-vue-next";
import { Button } from "@/components/ui/button";

interface Props {
  period: string;
  displayLabel: string;
  onPeriodChange: (period: string) => void;
  onNavigate: (direction: number) => void;
}

const props = defineProps<Props>();
</script>

<template>
  <div
    class="flex items-center gap-4 rounded-xl border border-border bg-card px-4 py-1.5 shadow-sm"
  >
    <Button
      variant="ghost"
      size="icon"
      @click="props.onNavigate(-1)"
      class="h-8 w-8 rounded-full p-1 transition-colors hover:bg-accent"
    >
      <ChevronLeft class="h-5 w-5 text-muted-foreground" />
    </Button>

    <span class="min-w-[120px] text-center text-sm font-bold capitalize">
      {{ props.displayLabel }}
    </span>

    <Button
      variant="ghost"
      size="icon"
      @click="props.onNavigate(1)"
      class="h-8 w-8 rounded-full p-1 transition-colors hover:bg-accent"
    >
      <ChevronRight class="h-5 w-5 text-muted-foreground" />
    </Button>
  </div>

  <!-- Period Tabs -->
  <div class="flex overflow-hidden rounded-xl bg-accent/50 p-1">
    <Button
      v-for="p in ['week', 'month', 'year']"
      :key="p"
      :variant="props.period === p ? 'default' : 'ghost'"
      size="sm"
      @click="props.onPeriodChange(p)"
      :class="[
        'rounded-lg px-4 py-1.5 text-xs font-bold capitalize transition-all',
        props.period === p
          ? 'bg-indigo-600 text-white shadow-lg hover:bg-indigo-800'
          : 'text-muted-foreground hover:text-foreground',
      ]"
    >
      {{ p }}
    </Button>
  </div>
</template>
