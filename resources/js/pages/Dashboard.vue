<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { dashboard } from '@/routes';

interface Props {
    stats: {
        totalSpent: number;
        totalIncome: number;
        transactionCount: number;
        avgDailySpent: number;
        highestExpense: number;
        comparisons: {
            spentDiff: number;
            incomeDiff: number;
        }
    };
    categoryBreakdown: Array<{ category: string; total: number }>;
    dailyTrends: Array<{ day: string; expense_total: number }>;
    expenses: any;
    filters: {
        start_date: string;
        end_date: string;
        category: string;
        search: string;
        period: string;
    };
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const startDate = ref(props.filters.start_date || '');
const endDate = ref(props.filters.end_date || '');
const category = ref(props.filters.category || '');
const period = ref(props.filters.period || 'month');

const applyFilters = () => {
    router.get(dashboard(), {
        search: search.value,
        start_date: startDate.value,
        end_date: endDate.value,
        category: category.value,
        period: period.value,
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

watch([startDate, endDate, category, period], () => {
    applyFilters();
});

const setPeriod = (p: string) => {
    period.value = p;
    // Reset manual dates when clicking period tabs
    startDate.value = '';
    endDate.value = '';
};
</script>

<template>
    <Head title="Expense Dashboard" />
    
    <div class="px-6 py-8 space-y-8 animate-in fade-in duration-700">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-foreground bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 to-purple-500">
                    Financial Overview
                </h1>
                <p class="text-muted-foreground mt-1">Track your spending and manage your budget efficiently.</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3">
                <!-- Period Tabs -->
                <div class="flex p-1 bg-accent/50 rounded-xl overflow-hidden self-start">
                    <button 
                        v-for="p in ['week', 'month', 'year']" 
                        :key="p"
                        @click="setPeriod(p)"
                        :class="[
                            'px-4 py-1.5 text-xs font-bold rounded-lg transition-all capitalize',
                            period === p ? 'bg-indigo-600 text-white shadow-lg' : 'text-muted-foreground hover:text-foreground'
                        ]"
                    >
                        {{ p }}
                    </button>
                </div>

                <button 
                    @click="exportData"
                    class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium transition-all rounded-lg border border-border bg-card hover:bg-accent hover:text-accent-foreground shadow-sm"
                >
                    <Download class="w-4 h-4" />
                    Export
                </button>
                <div class="flex items-center bg-card border border-border rounded-lg p-1 shadow-sm">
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
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-indigo-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-red-500/10 rounded-xl text-red-500">
                        <ArrowDownCircle class="w-6 h-6" />
                    </div>
                    <span 
                        v-if="stats.comparisons.spentDiff !== 0"
                        :class="[
                            'text-xs font-semibold px-2 py-0.5 rounded-full',
                            stats.comparisons.spentDiff > 0 ? 'bg-red-500/10 text-red-500' : 'bg-emerald-500/10 text-emerald-500'
                        ]"
                    >
                        {{ stats.comparisons.spentDiff > 0 ? '+' : '' }}{{ stats.comparisons.spentDiff }}%
                    </span>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Total Spent</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.totalSpent) }}</h3>
                <p class="text-xs text-muted-foreground mt-2">vs previous period</p>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-emerald-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-500">
                        <ArrowUpCircle class="w-6 h-6" />
                    </div>
                    <span 
                        v-if="stats.comparisons.incomeDiff !== 0"
                        :class="[
                            'text-xs font-semibold px-2 py-0.5 rounded-full',
                            stats.comparisons.incomeDiff >= 0 ? 'bg-emerald-500/10 text-emerald-500' : 'bg-red-500/10 text-red-500'
                        ]"
                    >
                        {{ stats.comparisons.incomeDiff > 0 ? '+' : '' }}{{ stats.comparisons.incomeDiff }}%
                    </span>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Total Income</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.totalIncome) }}</h3>
                <p class="text-xs text-muted-foreground mt-2">vs previous period</p>
            </div>

// Chart Data
const pieChartData = computed(() => ({
    labels: props.categoryBreakdown.map(c => c.category),
    datasets: [{
        backgroundColor: [
            '#6366f1', '#8b5cf6', '#ec4899', '#f43f5e', 
            '#f59e0b', '#10b981', '#06b6d4', '#3b82f6'
        ],
        data: props.categoryBreakdown.map(c => c.total),
        borderWidth: 0,
    }]
}));

const lineChartData = computed(() => ({
    labels: props.dailyTrends.map(t => t.day),
    datasets: [{
        label: 'Daily Spending',
        backgroundColor: 'rgba(99, 102, 241, 0.1)',
        borderColor: '#6366f1',
        data: props.dailyTrends.map(t => t.expense_total),
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#6366f1',
    }]
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom' as const,
            labels: {
                usePointStyle: true,
                padding: 20,
                color: '#94a3b8'
            }
        }
    }
};

const lineOptions = {
    ...chartOptions,
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                color: 'rgba(148, 163, 184, 0.1)'
            },
            ticks: { color: '#94a3b8' }
        },
        x: {
            grid: { display: false },
            ticks: { color: '#94a3b8' }
        }
    }
};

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
    // Basic CSV export logic
    const headers = ['Date', 'Category', 'Description', 'Amount', 'Type'];
    const rows = props.expenses.data.map((e: any) => [
        e.date,
        e.category,
        e.note,
        e.amount,
        e.type
    ]);
    
    let csvContent = "data:text/csv;charset=utf-8," 
        + headers.join(",") + "\n"
        + rows.map((e: any) => e.join(",")).join("\n");
        
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "expenses.csv");
    document.body.appendChild(link);
    link.click();
};
</script>

<template>
    <Head title="Expense Dashboard" />
    
    <div class="px-6 py-8 space-y-8 animate-in fade-in duration-700">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-foreground bg-clip-text text-transparent bg-gradient-to-r from-indigo-500 to-purple-500">
                    Financial Overview
                </h1>
                <p class="text-muted-foreground mt-1">Track your spending and manage your budget efficiently.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <button 
                    @click="exportData"
                    class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium transition-all rounded-lg border border-border bg-card hover:bg-accent hover:text-accent-foreground shadow-sm"
                >
                    <Download class="w-4 h-4" />
                    Export CSV
                </button>
                <div class="flex items-center bg-card border border-border rounded-lg p-1 shadow-sm">
                    <input 
                        type="date" 
                        v-model="startDate"
                        class="bg-transparent border-none text-sm px-2 py-1 focus:ring-0 text-foreground"
                    />
                    <span class="text-muted-foreground px-1">-</span>
                    <input 
                        type="date" 
                        v-model="endDate"
                        class="bg-transparent border-none text-sm px-2 py-1 focus:ring-0 text-foreground"
                    />
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-indigo-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-500">
                        <ArrowDownCircle class="w-6 h-6" />
                    </div>
                    <span class="text-xs font-semibold text-red-500 bg-red-500/10 px-2 py-0.5 rounded-full">-12%</span>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Total Spent</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.totalSpent) }}</h3>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-emerald-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-500/10 rounded-xl text-emerald-500">
                        <ArrowUpCircle class="w-6 h-6" />
                    </div>
                    <span class="text-xs font-semibold text-emerald-500 bg-emerald-500/10 px-2 py-0.5 rounded-full">+8%</span>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Total Income</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.totalIncome) }}</h3>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-purple-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-purple-500/10 rounded-xl text-purple-500">
                        <TrendingUp class="w-6 h-6" />
                    </div>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Daily Average</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.avgDailySpent) }}</h3>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-orange-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-500/10 rounded-xl text-orange-500">
                        <Wallet class="w-6 h-6" />
                    </div>
                </div>
                <p class="text-sm font-medium text-muted-foreground">Peak Spending</p>
                <h3 class="text-2xl font-bold mt-1">{{ formatCurrency(stats.highestExpense) }}</h3>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-card p-6 rounded-3xl border border-border/50 shadow-xl overflow-hidden">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <TrendingUp class="w-5 h-5 text-indigo-500" />
                        Spending Trends
                    </h3>
                </div>
                <div class="h-[300px]">
                    <Line :data="lineChartData" :options="lineOptions" />
                </div>
            </div>

            <div class="bg-card p-6 rounded-3xl border border-border/50 shadow-xl overflow-hidden">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <Filter class="w-5 h-5 text-purple-500" />
                        By Category
                    </h3>
                </div>
                <div class="h-[300px] relative">
                    <Pie :data="pieChartData" :options="chartOptions" />
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-card rounded-3xl border border-border/50 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4">
                <h3 class="text-lg font-bold">Recent Transactions</h3>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <input 
                            v-model="search"
                            @keyup.enter="applyFilters"
                            type="text" 
                            placeholder="Search notes..."
                            class="pl-10 pr-4 py-2 bg-accent/50 border-none rounded-xl text-sm w-full md:w-64 focus:ring-2 focus:ring-indigo-500 transition-all"
                        />
                    </div>
                    <select 
                        v-model="category"
                        class="bg-accent/50 border-none rounded-xl text-sm px-4 py-2 focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground"
                    >
                        <option value="">All Categories</option>
                        <option v-for="c in categoryBreakdown" :key="c.category" :value="c.category">
                            {{ c.category }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="bg-indigo-500/5 text-muted-foreground text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Transaction Details</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="expense in expenses.data" :key="expense.id" class="hover:bg-accent/30 transition-colors group">
                            <td class="px-6 py-4">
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
                                <div class="flex flex-col">
                                    <span class="font-bold text-foreground group-hover:text-indigo-500 transition-colors">{{ expense.note || 'No description' }}</span>
                                    <span class="text-xs text-muted-foreground">{{ expense.category }} • {{ expense.account }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-foreground/80">
                                {{ formatDate(expense.date) }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <span :class="['font-mono font-bold', expense.type === 'Expense' ? 'text-foreground' : 'text-emerald-500']">
                                    {{ expense.type === 'Expense' ? '-' : '+' }}{{ formatCurrency(expense.amount) }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="expenses.data.length === 0">
                            <td colspan="4" class="px-6 py-12 text-center text-muted-foreground">
                                No transactions found for the selected filters.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-6 border-t border-border flex items-center justify-between">
                <span class="text-xs font-medium text-muted-foreground">
                    Showing {{ expenses.from }}-{{ expenses.to }} of {{ expenses.total }}
                </span>
                <div class="flex items-center gap-2">
                    <Link
                        v-for="link in expenses.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        v-html="link.label"
                        :class="[
                            'px-4 py-2 border rounded-xl text-xs font-bold transition-all',
                            link.active ? 'bg-indigo-600 text-white border-indigo-600 shadow-lg shadow-indigo-600/30' : 'bg-card hover:bg-accent border-border text-muted-foreground',
                            !link.url ? 'opacity-50 cursor-not-allowed hidden' : ''
                        ]"
                    />
                </div>
            </div>
        </div>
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
