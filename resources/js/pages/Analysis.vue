<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import {
    Chart as ChartJS,
    Title, Tooltip, Legend, ArcElement,
    CategoryScale, LinearScale,
    PointElement, LineElement, BarElement, Filler
} from 'chart.js';
import { 
    TrendingUp, TrendingDown, ArrowUpRight, ArrowDownRight,
    Wallet, PiggyBank, BarChart3, Calendar, ChevronLeft, ChevronRight
} from 'lucide-vue-next';
import { computed } from 'vue';
import { Bar, Doughnut, Line } from 'vue-chartjs';

ChartJS.register(
    Title, Tooltip, Legend, ArcElement,
    CategoryScale, LinearScale,
    PointElement, LineElement, BarElement, Filler
);

interface Props {
    monthlyTrends: Array<{
        month: string; short: string;
        income: number; expense: number; net: number; transactions: number;
    }>;
    categoryBreakdown: Array<{ category: string; color: string; total: number; count: number }>;
    dayOfWeekPattern: Array<{ day: string; avg_amount: number; total_amount: number; count: number }>;
    topExpenses: Array<{ note: string; amount: number; date: string; category: string; account: string }>;
    accountSummary: Array<{ name: string; type: string; income: number; expense: number; net: number }>;
    categoryGrowth: Array<{ name: string; color: string; current: number; previous: number; change: number }>;
    summary: {
        currentMonthExpense: number;
        prevMonthExpense: number;
        monthOverMonthChange: number;
        currentMonthIncome: number;
        savingsRate: number;
        currentMonth: string;
        prevMonth: string;
        anchorDate: string;
    };
}

const props = defineProps<Props>();

const formatCurrency = (value: number) => {
    return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'LKR' }).format(value);
};

const movePeriod = (direction: number) => {
    const date = new Date(props.summary.anchorDate);
    date.setMonth(date.getMonth() + direction);
    
    router.get(route('analysis'), { 
        date: date.toISOString().split('T')[0] 
    }, { 
        preserveState: true,
        preserveScroll: true,
        replace: true
    });
};

// Monthly Trend Chart (Income vs Expense)
const monthlyTrendChart = computed(() => ({
    labels: props.monthlyTrends.map(t => t.short),
    datasets: [
        {
            label: 'Income',
            backgroundColor: 'rgba(16, 185, 129, 0.8)',
            data: props.monthlyTrends.map(t => t.income),
            borderRadius: 8,
            barThickness: 20,
        },
        {
            label: 'Expense',
            backgroundColor: 'rgba(239, 68, 68, 0.8)',
            data: props.monthlyTrends.map(t => t.expense),
            borderRadius: 8,
            barThickness: 20,
        }
    ]
}));

// Net Savings Line
const netSavingsChart = computed(() => ({
    labels: props.monthlyTrends.map(t => t.short),
    datasets: [{
        label: 'Net Savings',
        borderColor: '#6366f1',
        backgroundColor: 'rgba(99, 102, 241, 0.1)',
        data: props.monthlyTrends.map(t => t.net),
        fill: true,
        tension: 0.4,
        pointBackgroundColor: '#6366f1',
        pointRadius: 5,
    }]
}));

// Category Doughnut
const categoryChart = computed(() => ({
    labels: props.categoryBreakdown.map(c => c.category),
    datasets: [{
        data: props.categoryBreakdown.map(c => c.total),
        backgroundColor: props.categoryBreakdown.map(c => c.color || '#6366f1'),
        borderWidth: 0,
        hoverOffset: 8,
    }]
}));

// Day of Week Bar
const dayOfWeekChart = computed(() => ({
    labels: props.dayOfWeekPattern.map(d => d.day),
    datasets: [{
        label: 'Avg Spending',
        backgroundColor: props.dayOfWeekPattern.map((_, i) => {
            const colors = ['#f43f5e', '#f59e0b', '#10b981', '#6366f1', '#8b5cf6', '#ec4899', '#ef4444'];

            return colors[i % colors.length];
        }),
        data: props.dayOfWeekPattern.map(d => d.avg_amount),
        borderRadius: 8,
        barThickness: 32,
    }]
}));

const barOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom' as const, labels: { usePointStyle: true, padding: 16, color: '#94a3b8' } }
    },
    scales: {
        y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.1)' }, ticks: { color: '#94a3b8' } },
        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
    }
};

const lineOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom' as const, labels: { usePointStyle: true, padding: 16, color: '#94a3b8' } }
    },
    scales: {
        y: { grid: { color: 'rgba(148,163,184,0.1)' }, ticks: { color: '#94a3b8' } },
        x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
    }
};

const doughnutOptions = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '70%',
    plugins: {
        legend: { position: 'right' as const, labels: { usePointStyle: true, padding: 12, color: '#94a3b8', font: { size: 11 } } }
    }
};
</script>

<template>
    <Head title="Analysis" />

    <div class="px-6 py-8 space-y-8 animate-in fade-in duration-700">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-emerald-500 to-teal-500">
                    Financial Analysis
                </h1>
                <p class="text-muted-foreground mt-1">Deep insights into your spending patterns and financial health.</p>
            </div>
            <div class="flex items-center gap-4 bg-card border border-border rounded-xl px-4 py-1.5 shadow-sm">
                <button @click="movePeriod(-1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                    <ChevronLeft class="w-5 h-5 text-muted-foreground" />
                </button>
                <span class="text-sm font-bold min-w-[120px] text-center capitalize">{{ summary.currentMonth }}</span>
                <button @click="movePeriod(1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                    <ChevronRight class="w-5 h-5 text-muted-foreground" />
                </button>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/5 rounded-full"></div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-red-500/10 rounded-xl text-red-500"><Wallet class="w-5 h-5" /></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-muted-foreground">This Month</span>
                </div>
                <p class="text-2xl font-bold">{{ formatCurrency(summary.currentMonthExpense) }}</p>
                <div class="flex items-center gap-1 mt-2">
                    <component :is="summary.monthOverMonthChange <= 0 ? ArrowDownRight : ArrowUpRight" 
                        :class="summary.monthOverMonthChange <= 0 ? 'text-emerald-500' : 'text-red-500'" class="w-4 h-4" />
                    <span :class="summary.monthOverMonthChange <= 0 ? 'text-emerald-500' : 'text-red-500'" class="text-xs font-bold">
                        {{ Math.abs(summary.monthOverMonthChange) }}% vs {{ summary.prevMonth }}
                    </span>
                </div>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/5 rounded-full"></div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-emerald-500/10 rounded-xl text-emerald-500"><TrendingUp class="w-5 h-5" /></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-muted-foreground">Income</span>
                </div>
                <p class="text-2xl font-bold">{{ formatCurrency(summary.currentMonthIncome) }}</p>
                <p class="text-xs text-muted-foreground mt-2">{{ summary.currentMonth }}</p>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full"></div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-indigo-500/10 rounded-xl text-indigo-500"><PiggyBank class="w-5 h-5" /></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-muted-foreground">Savings Rate</span>
                </div>
                <p class="text-2xl font-bold">{{ summary.savingsRate }}%</p>
                <p class="text-xs text-muted-foreground mt-2">of income saved this month</p>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl relative overflow-hidden">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-500/5 rounded-full"></div>
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-amber-500/10 rounded-xl text-amber-500"><BarChart3 class="w-5 h-5" /></div>
                    <span class="text-xs font-bold uppercase tracking-widest text-muted-foreground">Prev Month</span>
                </div>
                <p class="text-2xl font-bold">{{ formatCurrency(summary.prevMonthExpense) }}</p>
                <p class="text-xs text-muted-foreground mt-2">{{ summary.prevMonth }}</p>
            </div>
        </div>

        <!-- Charts Row 1: Monthly Trend + Net Savings -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Income vs Expense</h2>
                <p class="text-sm text-muted-foreground mb-4">Monthly comparison over 6 months</p>
                <div class="h-72">
                    <Bar :data="monthlyTrendChart" :options="barOptions" />
                </div>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Net Savings Trend</h2>
                <p class="text-sm text-muted-foreground mb-4">How your savings evolve each month</p>
                <div class="h-72">
                    <Line :data="netSavingsChart" :options="lineOptions" />
                </div>
            </div>
        </div>

        <!-- Charts Row 2: Category Breakdown + Day of Week -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Spending by Category</h2>
                <p class="text-sm text-muted-foreground mb-4">{{ summary.currentMonth }}</p>
                <div class="h-72">
                    <Doughnut :data="categoryChart" :options="doughnutOptions" />
                </div>
            </div>

            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Spending by Day of Week</h2>
                <p class="text-sm text-muted-foreground mb-4">Average over last 3 months</p>
                <div class="h-72">
                    <Bar :data="dayOfWeekChart" :options="{ ...barOptions, plugins: { ...barOptions.plugins, legend: { display: false } } }" />
                </div>
            </div>
        </div>

        <!-- Bottom Row: Category Growth + Top Expenses + Account Summary -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Category Growth -->
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Category Trends</h2>
                <p class="text-sm text-muted-foreground mb-4">vs previous month</p>
                <div class="space-y-3">
                    <div v-for="cat in categoryGrowth" :key="cat.name" class="flex items-center justify-between p-3 rounded-xl bg-accent/30 hover:bg-accent/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 rounded-full" :style="{ backgroundColor: cat.color }"></div>
                            <span class="text-sm font-medium">{{ cat.name }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-bold">{{ formatCurrency(cat.current) }}</span>
                            <span 
                                :class="cat.change <= 0 ? 'text-emerald-500 bg-emerald-500/10' : 'text-red-500 bg-red-500/10'"
                                class="text-xs font-bold px-2 py-0.5 rounded-full"
                            >
                                {{ cat.change > 0 ? '+' : '' }}{{ cat.change }}%
                            </span>
                        </div>
                    </div>
                    <div v-if="categoryGrowth.length === 0" class="text-center py-8 text-muted-foreground text-sm">
                        No category data available yet.
                    </div>
                </div>
            </div>

            <!-- Top Expenses -->
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Largest Expenses</h2>
                <p class="text-sm text-muted-foreground mb-4">All time top 5</p>
                <div class="space-y-3">
                    <div v-for="(expense, i) in topExpenses" :key="i" class="flex items-center justify-between p-3 rounded-xl bg-accent/30 hover:bg-accent/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <span class="text-lg font-bold text-muted-foreground/40 w-6">{{ i + 1 }}</span>
                            <div>
                                <p class="text-sm font-bold truncate max-w-[140px]">{{ expense.note || expense.category }}</p>
                                <p class="text-xs text-muted-foreground">{{ expense.date }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-mono font-bold text-red-500">-{{ formatCurrency(expense.amount) }}</span>
                    </div>
                    <div v-if="topExpenses.length === 0" class="text-center py-8 text-muted-foreground text-sm">
                        No expense data available yet.
                    </div>
                </div>
            </div>

            <!-- Account Summary -->
            <div class="bg-card p-6 rounded-2xl border border-border/50 shadow-xl">
                <h2 class="text-lg font-bold mb-1">Account Overview</h2>
                <p class="text-sm text-muted-foreground mb-4">Net flow per account</p>
                <div class="space-y-3">
                    <div v-for="acc in accountSummary" :key="acc.name" class="p-3 rounded-xl bg-accent/30 hover:bg-accent/50 transition-colors">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold">{{ acc.name }}</span>
                            <span :class="acc.net >= 0 ? 'text-emerald-500' : 'text-red-500'" class="text-sm font-mono font-bold">
                                {{ formatCurrency(acc.net) }}
                            </span>
                        </div>
                        <div class="flex gap-4 text-xs text-muted-foreground">
                            <span>In: <span class="text-emerald-500 font-bold">{{ formatCurrency(acc.income) }}</span></span>
                            <span>Out: <span class="text-red-500 font-bold">{{ formatCurrency(acc.expense) }}</span></span>
                        </div>
                    </div>
                    <div v-if="accountSummary.length === 0" class="text-center py-8 text-muted-foreground text-sm">
                        No account data available yet.
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
