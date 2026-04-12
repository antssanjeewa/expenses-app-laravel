<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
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
} from 'chart.js';
import {
    FileChartPie,
    TrendingUp,
    Calendar,
    PieChart,
    BarChart3,
    DollarSign,
    Download,
} from 'lucide-vue-next';
import { Pie, Line, Bar } from 'vue-chartjs';
import AppLayout from '@/layouts/AppLayout.vue';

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
    Filler,
);

interface Props {
    monthlyTrends: Array<{
        month: string;
        short: string;
        income: number;
        expense: number;
        net: number;
        transactions: number;
    }>;
    categoryBreakdown: Array<{
        category: string;
        color: string;
        total: number;
        count: number;
    }>;
    dayOfWeekPattern: Array<{
        day: string;
        avg_amount: number;
        total_amount: number;
        count: number;
    }>;
    topExpenses: Array<{
        note: string;
        amount: number;
        date: string;
        category: string;
        account: string;
    }>;
    accountSummary: Array<{
        name: string;
        type: string;
        income: number;
        expense: number;
        net: number;
    }>;
    categoryGrowth: Array<{
        name: string;
        color: string;
        current: number;
        previous: number;
        change: number;
    }>;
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

const {
    monthlyTrends,
    categoryBreakdown,
    dayOfWeekPattern,
    topExpenses,
    accountSummary,
    summary,
} = defineProps<Props>();

defineOptions({
    layout: AppLayout,
});
</script>

<template>
    <Head title="Reports" />

    <div class="animate-in px-6 py-8 duration-700 fade-in">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <h1
                    class="flex items-center gap-2 text-3xl font-bold tracking-tight"
                >
                    <FileChartPie class="h-8 w-8" />
                    Financial Reports
                </h1>
                <Link
                    href="/reports/pdf"
                    class="inline-flex items-center gap-2 rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                >
                    <Download class="h-4 w-4" />
                    Download PDF
                </Link>
            </div>
            <p class="mt-2 text-muted-foreground">
                Comprehensive analysis of your financial data
            </p>
        </div>

        <!-- Summary Cards -->
        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-lg border bg-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            Current Month Expenses
                        </p>
                        <p class="text-2xl font-bold">
                            ${{
                                Number(summary.currentMonthExpense).toFixed(2)
                            }}
                        </p>
                    </div>
                    <DollarSign class="h-8 w-8 text-red-500" />
                </div>
                <div class="mt-2 flex items-center text-sm">
                    <TrendingUp
                        class="mr-1 h-4 w-4"
                        :class="
                            summary.monthOverMonthChange >= 0
                                ? 'text-red-500'
                                : 'text-green-500'
                        "
                    />
                    <span
                        :class="
                            summary.monthOverMonthChange >= 0
                                ? 'text-red-500'
                                : 'text-green-500'
                        "
                    >
                        {{ Math.abs(summary.monthOverMonthChange) }}% from
                        {{ summary.prevMonth }}
                    </span>
                </div>
            </div>

            <div class="rounded-lg border bg-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            Current Month Income
                        </p>
                        <p class="text-2xl font-bold">
                            ${{ Number(summary.currentMonthIncome).toFixed(2) }}
                        </p>
                    </div>
                    <DollarSign class="h-8 w-8 text-green-500" />
                </div>
            </div>

            <div class="rounded-lg border bg-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            Savings Rate
                        </p>
                        <p class="text-2xl font-bold">
                            {{ summary.savingsRate }}%
                        </p>
                    </div>
                    <PieChart class="h-8 w-8 text-blue-500" />
                </div>
            </div>

            <div class="rounded-lg border bg-card p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-muted-foreground">
                            Net Income
                        </p>
                        <p class="text-2xl font-bold">
                            ${{
                                (
                                    Number(summary.currentMonthIncome) -
                                    Number(summary.currentMonthExpense)
                                ).toFixed(2)
                            }}
                        </p>
                    </div>
                    <BarChart3 class="h-8 w-8 text-purple-500" />
                </div>
            </div>
        </div>

        <!-- Monthly Trends -->
        <div class="mb-8 rounded-lg border bg-card p-6">
            <h2 class="mb-4 flex items-center gap-2 text-xl font-semibold">
                <TrendingUp class="h-5 w-5" />
                Monthly Trends (Last 6 Months)
            </h2>
            <Line
                :data="{
                    labels: monthlyTrends.map((t) => t.short),
                    datasets: [
                        {
                            label: 'Income',
                            data: monthlyTrends.map((t) => t.income),
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4,
                        },
                        {
                            label: 'Expenses',
                            data: monthlyTrends.map((t) => t.expense),
                            borderColor: 'rgb(239, 68, 68)',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                        },
                    ],
                }"
                :options="{
                    responsive: true,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return (
                                        context.dataset.label +
                                        ': $' +
                                        (context.parsed.y || 0).toFixed(2)
                                    );
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return '$' + value;
                                },
                            },
                        },
                    },
                }"
            />
        </div>

        <div class="mb-8 grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Category Breakdown -->
            <div class="rounded-lg border bg-card p-6">
                <h2 class="mb-4 flex items-center gap-2 text-xl font-semibold">
                    <PieChart class="h-5 w-5" />
                    Category Breakdown ({{ summary.currentMonth }})
                </h2>
                <Pie
                    :data="{
                        labels: categoryBreakdown.map((c) => c.category),
                        datasets: [
                            {
                                data: categoryBreakdown.map((c) => c.total),
                                backgroundColor: categoryBreakdown.map(
                                    (c) => c.color,
                                ),
                                borderWidth: 1,
                            },
                        ],
                    }"
                    :options="{
                        responsive: true,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return (
                                            context.label +
                                            ': $' +
                                            (context.parsed || 0).toFixed(2)
                                        );
                                    },
                                },
                            },
                        },
                    }"
                />
            </div>

            <!-- Day of Week Pattern -->
            <div class="rounded-lg border bg-card p-6">
                <h2 class="mb-4 flex items-center gap-2 text-xl font-semibold">
                    <Calendar class="h-5 w-5" />
                    Spending by Day of Week
                </h2>
                <Bar
                    :data="{
                        labels: dayOfWeekPattern.map((d) => d.day),
                        datasets: [
                            {
                                label: 'Average Amount',
                                data: dayOfWeekPattern.map((d) => d.avg_amount),
                                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                                borderColor: 'rgb(59, 130, 246)',
                                borderWidth: 1,
                            },
                        ],
                    }"
                    :options="{
                        responsive: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        return (
                                            'Avg: $' +
                                            (context.parsed.y || 0).toFixed(2)
                                        );
                                    },
                                },
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return '$' + value;
                                    },
                                },
                            },
                        },
                    }"
                />
            </div>
        </div>

        <!-- Top Expenses -->
        <div class="mb-8 rounded-lg border bg-card p-6">
            <h2 class="mb-4 text-xl font-semibold">Top Expenses</h2>
            <div class="space-y-4">
                <div
                    v-for="expense in topExpenses"
                    :key="expense.note"
                    class="flex items-center justify-between rounded-lg bg-muted/50 p-4"
                >
                    <div>
                        <p class="font-medium">{{ expense.note }}</p>
                        <p class="text-sm text-muted-foreground">
                            {{ expense.category }} • {{ expense.account }} •
                            {{ expense.date }}
                        </p>
                    </div>
                    <p class="text-lg font-semibold text-red-600">
                        ${{ Number(expense.amount).toFixed(2) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Account Summary -->
        <div class="rounded-lg border bg-card p-6">
            <h2 class="mb-4 text-xl font-semibold">Account Summary</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="py-2 text-left">Account</th>
                            <th class="py-2 text-right">Income</th>
                            <th class="py-2 text-right">Expense</th>
                            <th class="py-2 text-right">Net</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="account in accountSummary"
                            :key="account.name"
                            class="border-b"
                        >
                            <td class="py-2">
                                {{ account.name }} ({{ account.type }})
                            </td>
                            <td class="py-2 text-right text-green-600">
                                ${{ Number(account.income).toFixed(2) }}
                            </td>
                            <td class="py-2 text-right text-red-600">
                                ${{ Number(account.expense).toFixed(2) }}
                            </td>
                            <td
                                class="py-2 text-right font-semibold"
                                :class="
                                    Number(account.net) >= 0
                                        ? 'text-green-600'
                                        : 'text-red-600'
                                "
                            >
                                ${{ Number(account.net).toFixed(2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
