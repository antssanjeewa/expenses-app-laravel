<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { 
    Wallet, 
    ArrowUpCircle, 
    ArrowDownCircle, 
    TrendingUp, 
    Search, 
    Filter,
    ChevronLeft,
    ChevronRight,
    Download,
    ArrowRight,
    ArrowUpDown
} from 'lucide-vue-next';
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
    Filler
} from 'chart.js';
import { Pie, Line, Bar } from 'vue-chartjs';
import { dashboard } from '@/routes';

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

interface Props {
    stats: {
        totalSpent: number;
        totalIncome: number;
        transactionCount: number;
        avgDailySpent: number;
        highestExpense: number;
        totalBalance: number;
        cashBalance: number;
        comparisons: {
            spentDiff: number;
            incomeDiff: number;
        }
    };
    categoryBreakdown: Array<{ category: string; total: number }>;
    accountMetrics: Array<{ account: string; income: number; expense: number }>;
    dailyTrends: Array<{ day: string; expense_total: number }>;
    expenses: Array<any>;
    filters: {
        category: string;
        search: string;
        period: string;
        date: string;
        display_label: string;
    };
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const anchorDate = ref(props.filters.date || '');
const category = ref(props.filters.category || '');
const period = ref(props.filters.period || 'month');

const applyFilters = () => {
    router.get(dashboard(), {
        search: search.value,
        date: anchorDate.value,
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

watch([anchorDate, category, period], () => {
    applyFilters();
});

const setPeriod = (p: string) => {
    period.value = p;
};

const movePeriod = (direction: number) => {
    const date = new Date(anchorDate.value);
    if (period.value === 'month') {
        date.setMonth(date.getMonth() + direction);
    } else if (period.value === 'week') {
        date.setDate(date.getDate() + (direction * 7));
    } else if (period.value === 'year') {
        date.setFullYear(date.getFullYear() + direction);
    }
    anchorDate.value = date.toISOString().split('T')[0];
};

// Chart Data
const categoryChartData = computed(() => ({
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

const accountChartData = computed(() => ({
    labels: props.accountMetrics.map(a => a.account),
    datasets: [
        {
            label: 'Income',
            backgroundColor: '#10b981',
            data: props.accountMetrics.map(a => a.income),
            borderRadius: 6,
        },
        {
            label: 'Expense',
            backgroundColor: '#f43f5e',
            data: props.accountMetrics.map(a => a.expense),
            borderRadius: 6,
        }
    ]
}));

const lineChartData = computed(() => ({
    labels: props.dailyTrends.map(t => {
        const d = new Date(t.day);
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }),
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

const barOptions = {
    ...chartOptions,
    scales: {
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.1)' },
            ticks: { color: '#94a3b8' }
        },
        x: {
            grid: { display: false },
            ticks: { color: '#94a3b8' }
        }
    }
};

const lineOptions = {
    ...chartOptions,
    scales: {
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(148, 163, 184, 0.1)' },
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
    const headers = ['Date', 'Category', 'Description', 'Amount', 'Type'];
    const rows = props.expenses.map((e: any) => [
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
            
            <div class="flex flex-wrap items-center gap-3">
                <!-- Navigation Arrows -->
                <div class="flex items-center gap-4 bg-card border border-border rounded-xl px-4 py-1.5 shadow-sm">
                    <button @click="movePeriod(-1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                        <ChevronLeft class="w-5 h-5 text-muted-foreground" />
                    </button>
                    <span class="text-sm font-bold min-w-[120px] text-center capitalize">{{ props.filters.display_label }}</span>
                    <button @click="movePeriod(1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                        <ChevronRight class="w-5 h-5 text-muted-foreground" />
                    </button>
                </div>

                <!-- Period Tabs -->
                <div class="flex p-1 bg-accent/50 rounded-xl overflow-hidden">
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
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-indigo-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-indigo-500/10 rounded-xl text-indigo-500">
                        <Wallet class="w-6 h-6" />
                    </div>
                </div>
                <p class="text-sm font-medium text-muted-foreground uppercase tracking-widest text-xs">Total Balance</p>
                <h3 class="text-2xl font-bold mt-1 text-foreground">{{ formatCurrency(stats.totalBalance) }}</h3>
                <p class="text-[10px] text-muted-foreground mt-2 font-bold opacity-50">Combined across accounts</p>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-orange-500/10 transition-all group overflow-hidden relative border-l-4 border-l-orange-500">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-orange-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-500/10 rounded-xl text-orange-500">
                        <Wallet class="w-6 h-6" />
                    </div>
                </div>
                <p class="text-sm font-medium text-muted-foreground uppercase tracking-widest text-xs">Cash In Hand</p>
                <h3 class="text-2xl font-bold mt-1 text-foreground">{{ formatCurrency(stats.cashBalance) }}</h3>
                <p class="text-[10px] text-muted-foreground mt-2 font-bold opacity-50">Available cash</p>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl hover:shadow-red-500/10 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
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
                <p class="text-sm font-medium text-muted-foreground uppercase tracking-widest text-xs">Total Spent</p>
                <h3 class="text-2xl font-bold mt-1 text-foreground">{{ formatCurrency(stats.totalSpent) }}</h3>
                <p class="text-[10px] text-muted-foreground mt-2 font-bold opacity-50 capitalize">vs {{ period }} ago</p>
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
                <p class="text-sm font-medium text-muted-foreground uppercase tracking-widest text-xs">Total Income</p>
                <h3 class="text-2xl font-bold mt-1 text-foreground">{{ formatCurrency(stats.totalIncome) }}</h3>
                <p class="text-[10px] text-muted-foreground mt-2 font-bold opacity-50 capitalize">vs {{ period }} ago</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-card p-6 rounded-3xl border border-border/50 shadow-xl overflow-hidden lg:col-span-2">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <TrendingUp class="w-5 h-5 text-indigo-500" />
                        Daily Spending
                    </h3>
                </div>
                <div class="h-[300px]">
                    <Line :data="lineChartData" :options="lineOptions" />
                </div>
            </div>

            <div class="bg-card p-6 rounded-3xl border border-border/50 shadow-xl overflow-hidden">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <ArrowUpDown class="w-5 h-5 text-emerald-500" />
                        Account Performance
                    </h3>
                </div>
                <div class="h-[300px]">
                    <Bar :data="accountChartData" :options="barOptions" />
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
                    <Pie :data="categoryChartData" :options="chartOptions" />
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-card rounded-3xl border border-border/50 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-col">
                    <h3 class="text-lg font-bold">Recent Transactions</h3>
                    <p class="text-xs text-muted-foreground">Latest 10 records for the current period</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative flex-1 md:flex-initial">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <input 
                            v-model="search"
                            type="text" 
                            placeholder="Quick search..."
                            class="pl-10 pr-4 py-2 bg-accent/50 border-none rounded-xl text-sm w-full md:w-64 focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground"
                        />
                    </div>
                    <Link 
                        :href="route('expenses.index')"
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-bold bg-indigo-600 text-white rounded-xl shadow-lg shadow-indigo-600/20 hover:scale-105 transition-all"
                    >
                        View All
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left font-medium">
                    <thead>
                        <tr class="bg-indigo-500/5 text-muted-foreground text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Transaction Details</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        <tr v-for="expense in expenses" :key="expense.id" class="hover:bg-accent/30 transition-colors group">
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
                                <div class="flex flex-col">
                                    <span class="font-bold text-foreground group-hover:text-indigo-500 transition-colors">{{ expense.note || 'No description' }}</span>
                                    <span class="text-xs text-muted-foreground">{{ expense.category }} • {{ expense.account }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-foreground/80 whitespace-nowrap">
                                {{ formatDate(expense.date) }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <span :class="['font-mono font-bold', expense.type === 'Expense' ? 'text-foreground' : 'text-emerald-500']">
                                    {{ expense.type === 'Expense' ? '-' : '+' }}{{ formatCurrency(expense.amount) }}
                                </span>
                            </td>
                        </tr>
                        <tr v-if="expenses.length === 0">
                            <td colspan="4" class="px-6 py-24 text-center">
                                <div class="flex flex-col items-center justify-center space-y-3">
                                    <Filter class="w-12 h-12 text-muted-foreground/30" />
                                    <p class="text-muted-foreground">No transactions found for the selected period.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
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
