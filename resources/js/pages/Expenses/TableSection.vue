<script setup lang="ts">
import PeriodNavigation from "@/components/PeriodNavigation.vue";
import TransactionTable from "@/components/TransactionTable.vue";
import { usePeriodNavigation } from "@/composables/usePeriodNavigation";
import { Filters, Category, Account } from "@/types";
import { Link, router } from "@inertiajs/vue3";
import { useDebounceFn } from "@vueuse/core";
import { Search } from "lucide-vue-next";
import { ref, watch } from "vue";

interface Props {
  expenses: any;
  filters: Filters;
  categories: Category[];
  accounts: Account[];
}
const props = defineProps<Props>();

const { period, displayLabel, anchorDate, setPeriod, movePeriod } = usePeriodNavigation(
  props.filters.date,
  props.filters.period
);

const category = ref(props.filters.category || "");
const search = ref(props.filters.search || "");
const account = ref(props.filters.account || "");

const applyFilters = () => {
  router.get(
    route("expenses.index"),
    {
      search: search.value,
      category: category.value,
      account: account.value,
      date: anchorDate.value,
      period: period.value,
    },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    }
  );
};

const debouncedApply = useDebounceFn(applyFilters, 500);

watch(search, () => {
  debouncedApply();
});

watch([category, account, anchorDate, period], () => {
  applyFilters();
});

const clearFilters = () => {
  search.value = "";
  category.value = "";
  account.value = "";
};

const deleteExpense = (id: number) => {
  if (confirm("Are you sure you want to delete this transaction?")) {
    router.delete(route("expenses.destroy", id));
  }
};
</script>
<template>
  <div class="overflow-hidden rounded-3xl border border-border/50 bg-card shadow-xl">
    <!-- Filter Bar -->
    <div
      class="flex flex-col justify-between gap-4 border-b border-border bg-accent/10 p-6 md:flex-row md:items-center"
    >
      <div class="flex flex-1 items-center gap-3">
        <div class="relative flex-1">
          <Search
            class="absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-muted-foreground"
          />
          <input
            v-model="search"
            type="text"
            placeholder="Search by notes..."
            class="w-full rounded-xl border-border bg-card py-2.5 pr-4 pl-10 text-sm font-medium text-foreground transition-all focus:ring-2 focus:ring-indigo-500"
          />
        </div>
        <select
          v-model="category"
          class="min-w-[150px] rounded-xl border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-all focus:ring-2 focus:ring-indigo-500"
        >
          <option value="">All Categories</option>
          <option v-for="cat in categories" :key="cat.id" :value="cat.name">
            {{ cat.name }}
          </option>
        </select>
        <select
          v-model="account"
          class="min-w-[150px] rounded-xl border-border bg-card px-4 py-2.5 text-sm font-medium text-foreground transition-all focus:ring-2 focus:ring-indigo-500"
        >
          <option value="">All Accounts</option>
          <option v-for="acc in accounts" :key="acc.id" :value="acc.name">
            {{ acc.name }}
          </option>
        </select>
      </div>

      <div class="flex items-center gap-3">
        <PeriodNavigation
          :period="period"
          :display-label="displayLabel"
          :on-period-change="setPeriod"
          :on-navigate="(direction) => movePeriod(direction)"
        />
      </div>
    </div>

    <div class="overflow-x-auto">
      <TransactionTable
        :transactions="expenses.data"
        :show-account="true"
        :show-category="true"
        :show-actions="true"
        :empty-message="'No records found matching your filters.'"
        @delete-expense="deleteExpense"
        @clear-filters="clearFilters"
      />
    </div>

    <!-- Pagination -->
    <div
      class="flex flex-col items-center justify-between gap-4 border-t border-border bg-accent/5 p-6 md:flex-row"
    >
      <span class="text-sm font-bold text-muted-foreground">
        Showing {{ expenses.from || 0 }} to {{ expenses.to || 0 }} of
        {{ expenses.total }} results
      </span>
      <div
        class="flex items-center gap-1 overflow-hidden rounded-xl border border-border bg-card p-1"
      >
        <Link
          v-for="link in expenses.links"
          :key="link.label"
          :href="link.url || '#'"
          v-html="link.label"
          :class="[
            'rounded-lg px-4 py-2 text-xs font-bold transition-all',
            link.active
              ? 'bg-indigo-600 text-white'
              : 'text-muted-foreground hover:bg-accent',
            !link.url ? 'hidden cursor-not-allowed opacity-30' : '',
          ]"
        />
      </div>
    </div>
  </div>
</template>
