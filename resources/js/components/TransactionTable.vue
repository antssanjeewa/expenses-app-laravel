<script setup lang="ts">
import { Trash2, Filter } from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { useFormatters } from '@/composables/useFormatters';

interface Transaction {
    id: number;
    type: 'Expense' | 'Income';
    account: string;
    category: string;
    note?: string;
    date: string;
    amount: number;
}

interface Props {
    transactions: Transaction[];
    showAccount?: boolean;
    showCategory?: boolean;
    showActions?: boolean;
    onDelete?: (id: number) => void;
    emptyMessage?: string;
    onClearFilters?: () => void;
}

const props = defineProps<Props>();
const { formatCurrency, formatDate } = useFormatters();
</script>

<template>
    <div class="overflow-x-auto">
        <table class="w-full text-left font-medium">
            <thead>
                <tr
                    class="bg-indigo-500/5 text-xs font-bold tracking-wider text-muted-foreground uppercase"
                >
                    <th class="px-6 py-4">Status</th>
                    <th v-if="showAccount" class="px-6 py-4">Account</th>
                    <th v-if="showCategory" class="px-6 py-4">Category</th>
                    <th class="px-6 py-4">Note</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4 text-right">Amount</th>
                    <th v-if="showActions" class="px-6 py-4 text-right">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                <tr
                    v-for="transaction in transactions"
                    :key="transaction.id"
                    class="group transition-colors hover:bg-accent/30"
                >
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span
                            :class="[
                                'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                transaction.type === 'Expense'
                                    ? 'bg-red-500/10 text-red-500'
                                    : 'bg-emerald-500/10 text-emerald-500',
                            ]"
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full bg-current"
                            ></span>
                            {{ transaction.type }}
                        </span>
                    </td>

                    <td v-if="showAccount" class="px-6 py-4">
                        <span
                            class="rounded bg-accent/50 px-2 py-1 text-xs font-bold"
                        >
                            {{ transaction.account }}
                        </span>
                    </td>

                    <td v-if="showCategory" class="px-6 py-4 text-sm">
                        {{ transaction.category }}
                    </td>

                    <td
                        class="max-w-xs truncate px-6 py-4 text-sm font-bold text-foreground"
                    >
                        {{ transaction.note || '—' }}
                    </td>

                    <td
                        class="px-6 py-4 text-sm whitespace-nowrap text-foreground/80"
                    >
                        {{ formatDate(transaction.date) }}
                    </td>

                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        <span
                            :class="[
                                'font-mono text-base font-bold',
                                transaction.type === 'Expense'
                                    ? 'text-foreground'
                                    : 'text-emerald-500',
                            ]"
                        >
                            {{ transaction.type === 'Expense' ? '-' : '+'
                            }}{{ formatCurrency(transaction.amount) }}
                        </span>
                    </td>

                    <td v-if="showActions" class="px-6 py-4 text-right">
                        <Button
                            variant="ghost"
                            size="icon"
                            @click="onDelete?.(transaction.id)"
                            class="opacity-0 transition-opacity group-hover:opacity-100"
                        >
                            <Trash2 class="h-4 w-4 text-destructive" />
                        </Button>
                    </td>
                </tr>

                <tr v-if="transactions.length === 0">
                    <td
                        :colspan="
                            5 +
                            (showAccount ? 1 : 0) +
                            (showCategory ? 1 : 0) +
                            (showActions ? 1 : 0)
                        "
                        class="px-6 py-24 text-center"
                    >
                        <div
                            class="flex flex-col items-center justify-center space-y-3"
                        >
                            <Filter
                                class="h-12 w-12 text-muted-foreground/30"
                            />
                            <p class="font-bold text-muted-foreground">
                                {{ emptyMessage || 'No transactions found.' }}
                            </p>
                            <button
                                v-if="onClearFilters"
                                @click="onClearFilters"
                                class="text-sm font-bold text-indigo-500 underline"
                            >
                                Clear all filters
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
