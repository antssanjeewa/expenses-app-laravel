<script setup lang="ts">
import { Head, usePage } from "@inertiajs/vue3";
import TableSection from "./TableSection.vue";
import { Filters, Category, Account } from "@/types";
import ImportCsvDialog from "./ImportCsvDialog.vue";
import { useCsvExport } from "@/composables/useCsvExport";
import { computed } from "vue";
import { Download } from "lucide-vue-next";
import AddTransactionDialog from "./AddTransactionDialog.vue";
const { downloadCsv } = useCsvExport();
const page = usePage();
const flashSuccess = computed(() => (page.props as any).flash?.success);

interface Props {
  expenses: any;
  filters: Filters;
  categories: Category[];
  accounts: Account[];
}
const props = defineProps<Props>();

const pdfDownloadUrl = computed(() => {
  return route("expenses.pdf", {
    period: props.filters.period,
    date: props.filters.date,
    category: props.filters.category,
    account: props.filters.account,
    search: props.filters.search,
  });
});

const exportData = () => {
  const headers = ["Date", "Category", "Description", "Amount", "Type", "Account"];
  const rows = props.expenses.data.map((e: any) => [
    e.date,
    e.category,
    e.note,
    e.amount,
    e.type,
    e.account,
  ]);

  downloadCsv(rows, headers, "transaction_history.csv");
};
</script>

<template>
  <Head title="Transaction History" />

  <div v-if="flashSuccess" class="alert alert-success">
    {{ flashSuccess }}
  </div>

  <div class="animate-in space-y-8 px-6 py-8 duration-700 fade-in slide-in-from-bottom-4">
    <!-- Header Section -->
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
      <div>
        <h1 class="text-3xl font-bold tracking-tight text-foreground">
          Transaction History
        </h1>
        <p class="mt-1 text-muted-foreground">
          Manage and audit all your financial records.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-3">
        <a
          :href="pdfDownloadUrl"
          target="_blank"
          rel="noreferrer noopener"
          class="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-4 py-1.5 text-sm font-medium shadow-sm transition-all hover:bg-accent hover:text-accent-foreground"
        >
          <Download class="h-4 w-4" />
          Download PDF
        </a>

        <button
          @click="exportData"
          class="inline-flex items-center gap-2 rounded-lg border border-border bg-card px-4 py-1.5 text-sm font-medium shadow-sm transition-all hover:bg-accent hover:text-accent-foreground"
        >
          <Download class="h-4 w-4" />
          Export CSV
        </button>

        <ImportCsvDialog />

        <AddTransactionDialog :accounts="accounts" :categories="categories" />
      </div>
    </div>

    <!-- Transactions Table -->
    <TableSection v-bind="props" />
  </div>
</template>
