<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { 
    Search, 
    Filter,
    ChevronLeft,
    Download,
    LayoutDashboard
} from 'lucide-vue-next';

interface Props {
    expenses: any;
    filters: {
        category?: string;
        search?: string;
        start_date?: string;
        end_date?: string;
    };
    categories: string[];
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const startDate = ref(props.filters.start_date || '');
const endDate = ref(props.filters.end_date || '');

const applyFilters = () => {
    router.get(route('expenses.index'), {
        search: search.value,
        category: category.value,
        start_date: startDate.value,
        end_date: endDate.value,
    }, {
        preserveState: true,
        replace: true,
        preserveScroll: true,
    });
};

const debouncedApply = useDebounceFn(applyFilters, 500);

watch(search, () => {
    debouncedApply();
});

watch([category, startDate, endDate], () => {
    applyFilters();
});

const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'LKR',
    }).format(value);
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric'
    });
};

const exportData = () => {
    const headers = ['Date', 'Category', 'Description', 'Amount', 'Type', 'Account'];
    const rows = props.expenses.data.map((e: any) => [
        e.date,
        e.category,
        e.note,
        e.amount,
        e.type,
        e.account
    ]);
    
    let csvContent = "data:text/csv;charset=utf-8," 
        + headers.join(",") + "\n"
        + rows.map((e: any) => e.join(",")).join("\n");
        
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "transaction_history.csv");
    document.body.appendChild(link);
    link.click();
};
</script>

<template>
    <Head title="Transaction History" />
    
    <div class="px-6 py-8 space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <Link :href="route('dashboard')" class="text-xs font-bold text-indigo-500 hover:text-indigo-600 transition-colors uppercase tracking-widest flex items-center gap-1">
                        <ChevronLeft class="w-3 h-3" />
                        Back to Dashboard
                    </Link>
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-foreground">
                    Transaction History
                </h1>
                <p class="text-muted-foreground mt-1">Manage and audit all your financial records.</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center bg-card border border-border rounded-xl p-1 shadow-sm">
                    <input 
                        type="date" 
                        v-model="startDate"
                        class="bg-transparent border-none text-xs px-2 py-1 focus:ring-0 text-foreground"
                    />
                    <span class="text-muted-foreground px-1">-</span>
                    <input 
                        type="date" 
                        v-model="endDate"
                        class="bg-transparent border-none text-xs px-2 py-1 focus:ring-0 text-foreground"
                    />
                </div>

                <button 
                    @click="exportData"
                    class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium transition-all rounded-lg border border-border bg-card hover:bg-accent hover:text-accent-foreground shadow-sm"
                >
                    <Download class="w-4 h-4" />
                    Export Full
                </button>
            </div>
        </div>

        <div class="bg-card rounded-3xl border border-border/50 shadow-xl overflow-hidden">
            <!-- Filter Bar -->
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4 bg-accent/10">
                <div class="relative flex-1">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                    <input 
                        v-model="search"
                        type="text" 
                        placeholder="Search by notes or description..."
                        class="pl-10 pr-4 py-2.5 bg-card border-border rounded-xl text-sm w-full focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground"
                    />
                </div>
                <div class="flex items-center gap-3">
                    <select 
                        v-model="category"
                        class="bg-card border-border rounded-xl text-sm px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground min-w-[180px]"
                    >
                        <option value="">All Categories</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.name">
                            {{ cat.name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left font-medium">
                    <thead>
                        <tr class="bg-indigo-500/5 text-muted-foreground text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Account</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Note</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="expense in expenses.data" :key="expense.id" class="hover:bg-accent/30 transition-colors group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span 
                                    :class="[
                                        'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold',
                                        expense.type === 'Expense' ? 'bg-red-500/10 text-red-500' : 'bg-emerald-500/10 text-emerald-500'
                                    ]"
                                >
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ expense.type }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-accent/50 px-2 py-1 rounded text-xs font-bold">{{ expense.account }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ expense.category }}
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-foreground max-w-xs truncate">
                                {{ expense.note || '—' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-foreground/80 whitespace-nowrap">
                                {{ formatDate(expense.date) }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span :class="['font-mono font-bold text-base', expense.type === 'Expense' ? 'text-foreground' : 'text-emerald-500']">
                                    {{ expense.type === 'Expense' ? '-' : '+' }}{{ formatCurrency(expense.amount) }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="expenses.data.length === 0">
                            <td colspan="6" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <Filter class="w-12 h-12 text-muted-foreground/30" />
                                    <p class="text-muted-foreground font-bold">No records found matching your filters.</p>
                                    <button @click="search = ''; category = ''; startDate = ''; endDate = ''" class="text-indigo-500 text-sm font-bold underline">Clear all filters</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-border flex flex-col md:flex-row items-center justify-between gap-4 bg-accent/5">
                <span class="text-sm font-bold text-muted-foreground">
                    Showing {{ expenses.from || 0 }} to {{ expenses.to || 0 }} of {{ expenses.total }} results
                </span>
                <div class="flex items-center gap-1 border border-border rounded-xl overflow-hidden bg-card p-1">
                    <Link
                        v-for="link in expenses.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        :class="[
                            'px-4 py-2 text-xs font-bold transition-all rounded-lg',
                            link.active ? 'bg-indigo-600 text-white' : 'hover:bg-accent text-muted-foreground',
                            !link.url ? 'opacity-30 cursor-not-allowed hidden' : ''
                        ]"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Custom scrollbar */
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
