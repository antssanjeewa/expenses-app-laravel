<template>
  <div class="overflow-hidden rounded-3xl border border-border/50 bg-card p-6 shadow-xl">
    <div class="mb-8 flex items-center justify-between">
      <h3 class="flex items-center gap-2 text-lg font-bold">
        <slot name="header" />
      </h3>
    </div>
    <div class="h-[300px]">
      <slot />
    </div>
  </div>
</template>
