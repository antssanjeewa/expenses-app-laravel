<script setup lang="ts">
import { computed } from "vue";

interface Props {
  title: string;
  value: number;
  subtitle?: string;
  icon: any;
  color: string;
  change?: number;
  changeLabel?: string;
}

const props = defineProps<Props>();

const formattedValue = computed(() => {
  if (
    props.title.toLowerCase().includes("balance") ||
    props.title.toLowerCase().includes("spent") ||
    props.title.toLowerCase().includes("income")
  ) {
    return new Intl.NumberFormat("en-US", {
      style: "currency",
      currency: "LKR",
    }).format(props.value);
  }

  return props.value.toString();
});

const changeColor = computed(() => {
  if (!props.change) {
    return "";
  }

  return props.change >= 0 ? "text-emerald-500" : "text-red-500";
});

const changeIcon = computed(() => {
  if (!props.change) {
    return "";
  }

  return props.change >= 0 ? "↑" : "↓";
});
</script>

<template>
  <div
    class="group relative overflow-hidden rounded-2xl border border-border/50 bg-card p-6 transition-all"
  >
    <div
      class="absolute -top-8 -right-8 h-24 w-38 rounded-full transition-transform duration-700 group-hover:scale-650"
      :class="`bg-${color}-500/5`"
    ></div>

    <div class="mb-4 flex items-center justify-between">
      <div :class="`p-3 bg-${color}-500/10 rounded-xl text-${color}-500`">
        <component :is="icon" class="h-6 w-6" />
      </div>

      <span
        v-if="change !== undefined"
        :class="[
          'rounded-full px-2 py-0.5 text-xs font-semibold -mt-8',
          change >= 0
            ? `bg-emerald-500/10 text-emerald-500`
            : `bg-red-500/10 text-red-500`,
        ]"
      >
        {{ changeIcon }}{{ Math.abs(change) }}%
      </span>
    </div>

    <p
      class="text-sm text-xs font-medium tracking-widest text-muted-foreground uppercase"
    >
      {{ title }}
    </p>

    <h3 class="mt-1 text-2xl font-bold text-foreground">
      {{ formattedValue }}
    </h3>

    <p class="mt-2 text-[10px] font-bold text-muted-foreground opacity-50">
      {{ subtitle || "Current period" }}
    </p>
  </div>
</template>
