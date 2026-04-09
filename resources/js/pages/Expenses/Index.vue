<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';
import { useDebounceFn } from '@vueuse/core';
import { 
    Search, 
    Filter,
    ChevronLeft,
    ChevronRight,
    Download,
    Plus,
    Trash2,
    Upload,
    FileSpreadsheet,
    CheckCircle2
} from 'lucide-vue-next';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { 
    Dialog, 
    DialogContent, 
    DialogHeader, 
    DialogTitle, 
    DialogFooter 
} from '@/components/ui/dialog';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';

interface Category {
    id: number;
    name: string;
    type: string;
}

interface Account {
    id: number;
    name: string;
    type: string;
}

interface Props {
    expenses: any;
    filters: {
        category?: string;
        search?: string;
        period?: string;
        date?: string;
        display_label?: string;
        account?: string;
    };
    categories: Category[];
    accounts: Account[];
}

const props = defineProps<Props>();

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const account = ref(props.filters.account || '');
const anchorDate = ref(props.filters.date || '');
const period = ref(props.filters.period || 'month');
const isDialogOpen = ref(false);
const isImportDialogOpen = ref(false);
const importForm = useForm<{ csv_file: File | null }>({ csv_file: null });
const isDragging = ref(false);
const page = usePage();
const flashSuccess = computed(() => (page.props as any).flash?.success);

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

const form = useForm({
    account_id: '',
    category_id: '',
    amount: 0,
    type: 'Expense',
    note: '',
    date: new Date().toISOString().split('T')[0],
    payment_type: 'Cash',
    currency: 'LKR',
});

const openCreateModal = () => {
    form.reset();
    form.date = new Date().toISOString().split('T')[0];
    isDialogOpen.value = true;
};

const submitTransaction = () => {
    form.post(route('expenses.store'), {
        onSuccess: () => {
            isDialogOpen.value = false;
            form.reset();
        },
    });
};

const deleteExpense = (id: number) => {
    if (confirm('Are you sure you want to delete this transaction?')) {
        router.delete(route('expenses.destroy', id));
    }
};

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    if (target.files?.length) {
        importForm.csv_file = target.files[0];
    }
};

const handleDrop = (event: DragEvent) => {
    isDragging.value = false;
    const files = event.dataTransfer?.files;
    if (files?.length) {
        importForm.csv_file = files[0];
    }
};

const submitImport = () => {
    importForm.post(route('expenses.import'), {
        forceFormData: true,
        onSuccess: () => {
            isImportDialogOpen.value = false;
            importForm.reset();
        },
    });
};

const applyFilters = () => {
    router.get(route('expenses.index'), {
        search: search.value,
        category: category.value,
        account: account.value,
        date: anchorDate.value,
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

watch([category, account, anchorDate, period], () => {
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
                <button 
                    @click="exportData"
                    class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium transition-all rounded-lg border border-border bg-card hover:bg-accent hover:text-accent-foreground shadow-sm"
                >
                    <Download class="w-4 h-4" />
                    Export
                </button>

                <Button @click="isImportDialogOpen = true" variant="outline" size="sm">
                    <Upload class="mr-2 h-4 w-4" />
                    Import CSV
                </Button>

                <Button @click="openCreateModal" size="sm">
                    <Plus class="mr-2 h-4 w-4" />
                    Add Transaction
                </Button>
            </div>
        </div>

        <div class="bg-card rounded-3xl border border-border/50 shadow-xl overflow-hidden">
            <!-- Filter Bar -->
            <div class="p-6 border-b border-border flex flex-col md:flex-row md:items-center justify-between gap-4 bg-accent/10">
                <div class="flex items-center gap-3 flex-1">
                    <div class="relative flex-1">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" />
                        <input 
                            v-model="search"
                            type="text" 
                            placeholder="Search by notes..."
                            class="pl-10 pr-4 py-2.5 bg-card border-border rounded-xl text-sm w-full focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground"
                        />
                    </div>
                    <select 
                        v-model="category"
                        class="bg-card border-border rounded-xl text-sm px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground min-w-[150px]"
                    >
                        <option value="">All Categories</option>
                        <option v-for="cat in categories" :key="cat.id" :value="cat.name">
                            {{ cat.name }}
                        </option>
                    </select>
                    <select 
                        v-model="account"
                        class="bg-card border-border rounded-xl text-sm px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 transition-all font-medium text-foreground min-w-[150px]"
                    >
                        <option value="">All Accounts</option>
                        <option v-for="acc in accounts" :key="acc.id" :value="acc.name">
                            {{ acc.name }}
                        </option>
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Period Tabs -->
                    <div class="flex p-1 bg-accent/50 rounded-xl overflow-hidden">
                        <button 
                            v-for="p in ['week', 'month', 'year']" 
                            :key="p"
                            @click="setPeriod(p)"
                            :class="[
                                'px-3 py-1.5 text-xs font-bold rounded-lg transition-all capitalize',
                                period === p ? 'bg-indigo-600 text-white shadow-lg' : 'text-muted-foreground hover:text-foreground'
                            ]"
                        >
                            {{ p }}
                        </button>
                    </div>
                    <!-- Navigation Arrows -->
                    <div class="flex items-center gap-2 bg-card border border-border rounded-xl px-3 py-1.5 shadow-sm">
                        <button @click="movePeriod(-1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                            <ChevronLeft class="w-4 h-4 text-muted-foreground" />
                        </button>
                        <span class="text-sm font-bold min-w-[110px] text-center capitalize">{{ filters.display_label }}</span>
                        <button @click="movePeriod(1)" class="p-1 hover:bg-accent rounded-full transition-colors">
                            <ChevronRight class="w-4 h-4 text-muted-foreground" />
                        </button>
                    </div>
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
                            <th class="px-6 py-4 text-right">Actions</th>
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
                            <td class="px-6 py-4 text-right">
                                <Button variant="ghost" size="icon" @click="deleteExpense(expense.id)" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                    <Trash2 class="h-4 w-4 text-destructive" />
                                </Button>
                            </td>
                        </tr>
                        <tr v-if="expenses.data.length === 0">
                            <td colspan="7" class="px-6 py-24 text-center">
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
   

    <!-- Add Transaction Dialog -->
    <Dialog :open="isDialogOpen" @update:open="isDialogOpen = $event">
        <DialogContent class="sm:max-w-[500px]">
            <DialogHeader>
                <DialogTitle>Add Transaction</DialogTitle>
            </DialogHeader>
            
            <form @submit.prevent="submitTransaction" class="grid gap-4 py-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="type">Type</Label>
                        <Select v-model="form.type">
                            <SelectTrigger>
                                <SelectValue placeholder="Select type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="Expense">Expense</SelectItem>
                                <SelectItem value="Income">Income</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    
                    <div class="grid gap-2">
                        <Label for="amount">Amount</Label>
                        <Input id="amount" type="number" step="0.01" v-model="form.amount" placeholder="0.00" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="account">Account</Label>
                        <Select v-model="form.account_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Select account" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="acc in accounts" :key="acc.id" :value="String(acc.id)">
                                    {{ acc.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="grid gap-2">
                        <Label for="category">Category</Label>
                        <Select v-model="form.category_id">
                            <SelectTrigger>
                                <SelectValue placeholder="Select category" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="cat in categories" :key="cat.id" :value="String(cat.id)">
                                    {{ cat.name }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="date">Date</Label>
                        <Input id="date" type="date" v-model="form.date" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="payment_type">Payment Method</Label>
                        <Select v-model="form.payment_type">
                            <SelectTrigger>
                                <SelectValue placeholder="Payment method" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="Cash">Cash</SelectItem>
                                <SelectItem value="Debit card">Debit Card</SelectItem>
                                <SelectItem value="Credit card">Credit Card</SelectItem>
                                <SelectItem value="Bank transfer">Bank Transfer</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="note">Note</Label>
                    <Input id="note" v-model="form.note" placeholder="What was this for?" />
                </div>

                <DialogFooter class="pt-4">
                    <Button type="button" variant="ghost" @click="isDialogOpen = false">Cancel</Button>
                    <Button type="submit" :disabled="form.processing">
                        Add Transaction
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>

    <!-- Import CSV Dialog -->
    <Dialog :open="isImportDialogOpen" @update:open="isImportDialogOpen = $event">
        <DialogContent class="sm:max-w-[480px]">
            <DialogHeader>
                <DialogTitle>Import Transactions from CSV</DialogTitle>
            </DialogHeader>
            
            <form @submit.prevent="submitImport" class="grid gap-4 py-4">
                <div 
                    class="border-2 border-dashed rounded-xl p-8 text-center transition-all cursor-pointer"
                    :class="isDragging ? 'border-indigo-500 bg-indigo-500/5' : 'border-border hover:border-indigo-400 hover:bg-accent/30'"
                    @dragover.prevent="isDragging = true"
                    @dragleave.prevent="isDragging = false"
                    @drop.prevent="handleDrop"
                    @click="($refs.fileInput as HTMLInputElement)?.click()"
                >
                    <div v-if="!importForm.csv_file" class="space-y-3">
                        <FileSpreadsheet class="mx-auto h-12 w-12 text-muted-foreground/40" />
                        <div>
                            <p class="text-sm font-semibold">Drop your CSV file here</p>
                            <p class="text-xs text-muted-foreground mt-1">or click to browse</p>
                        </div>
                    </div>
                    <div v-else class="space-y-2">
                        <CheckCircle2 class="mx-auto h-10 w-10 text-emerald-500" />
                        <p class="text-sm font-bold text-emerald-600">{{ importForm.csv_file.name }}</p>
                        <p class="text-xs text-muted-foreground">{{ (importForm.csv_file.size / 1024).toFixed(1) }} KB</p>
                    </div>
                    <input 
                        ref="fileInput"
                        type="file" 
                        accept=".csv,.txt"
                        class="hidden"
                        @change="handleFileSelect"
                    />
                </div>

                <div class="bg-accent/30 rounded-lg p-3 text-xs text-muted-foreground space-y-1">
                    <p class="font-semibold text-foreground">Expected CSV columns:</p>
                    <p class="font-mono">account, category, currency, amount, ref_currency_amount, type, payment_type, note, date, transfer, payee, labels</p>
                </div>

                <DialogFooter class="pt-2">
                    <Button type="button" variant="ghost" @click="isImportDialogOpen = false; importForm.reset()">Cancel</Button>
                    <Button type="submit" :disabled="importForm.processing || !importForm.csv_file">
                        <Upload class="mr-2 h-4 w-4" />
                        {{ importForm.processing ? 'Importing...' : 'Import' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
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
