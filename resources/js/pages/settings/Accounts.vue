<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { Plus, Pencil, Trash2, Wallet } from 'lucide-vue-next';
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

interface Account {
    id: number;
    name: string;
    type: string;
    color: string;
    balance: number;
}

const props = defineProps<{
    accounts: Account[];
}>();

const isDialogOpen = ref(false);
const editingAccount = ref<Account | null>(null);

const form = useForm({
    name: '',
    type: 'Cash',
    color: '#6366f1',
    balance: 0,
});

const openCreateModal = () => {
    editingAccount.value = null;
    form.reset();
    isDialogOpen.value = true;
};

const openEditModal = (account: Account) => {
    editingAccount.value = account;
    form.name = account.name;
    form.type = account.type;
    form.color = account.color;
    form.balance = account.balance;
    isDialogOpen.value = true;
};

const submit = () => {
    if (editingAccount.value) {
        form.put(route('accounts.update', editingAccount.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('accounts.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteAccount = (id: number) => {
    if (confirm('Are you sure you want to delete this account?')) {
        form.delete(route('accounts.destroy', id));
    }
};

const closeModal = () => {
    isDialogOpen.value = false;
    form.reset();
};
</script>

<template>
    <div>
        <Head title="Accounts" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium">Accounts</h3>
                    <p class="text-sm text-muted-foreground">Manage your bank accounts, wallets, and cards.</p>
                </div>
                <Button @click="openCreateModal" size="sm">
                    <Plus class="mr-2 h-4 w-4" />
                    Add Account
                </Button>
            </div>

            <div class="grid gap-4">
                <div 
                    v-for="account in accounts" 
                    :key="account.id"
                    class="flex items-center justify-between p-4 bg-card border border-border rounded-xl shadow-sm hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div 
                            class="p-2 rounded-lg"
                            :style="{ backgroundColor: `${account.color}20`, color: account.color }"
                        >
                            <Wallet class="h-5 w-5" />
                        </div>
                        <div>
                            <h4 class="font-bold">{{ account.name }}</h4>
                            <p class="text-xs text-muted-foreground">{{ account.type }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="text-right mr-4">
                            <p class="text-sm font-mono font-bold">{{ new Intl.NumberFormat('en-US', { style: 'currency', currency: 'LKR' }).format(account.balance) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <Button variant="ghost" size="icon" @click="openEditModal(account)">
                                <Pencil class="h-4 w-4 text-muted-foreground" />
                            </Button>
                            <Button variant="ghost" size="icon" @click="deleteAccount(account.id)">
                                <Trash2 class="h-4 w-4 text-destructive" />
                            </Button>
                        </div>
                    </div>
                </div>

                <div v-if="accounts.length === 0" class="text-center py-12 border border-dashed border-border rounded-xl">
                    <Wallet class="mx-auto h-12 w-12 text-muted-foreground opacity-20" />
                    <h3 class="mt-4 text-sm font-semibold">No accounts found</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Get started by creating a new account.</p>
                    <div class="mt-6">
                        <Button @click="openCreateModal" variant="outline" size="sm">
                            <Plus class="mr-2 h-4 w-4" />
                            New Account
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <Dialog :open="isDialogOpen" @update:open="isDialogOpen = $event">
            <DialogContent class="sm:max-w-[425px]">
                <DialogHeader>
                    <DialogTitle>{{ editingAccount ? 'Edit Account' : 'Create Account' }}</DialogTitle>
                </DialogHeader>
                
                <form @submit.prevent="submit" class="grid gap-4 py-4">
                    <div class="grid gap-2">
                        <Label for="name">Account Name</Label>
                        <Input id="name" v-model="form.name" placeholder="e.g. My Savings" />
                    </div>
                    
                    <div class="grid gap-2">
                        <Label for="type">Account Type</Label>
                        <Select v-model="form.type">
                            <SelectTrigger>
                                <SelectValue placeholder="Select type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="Cash">Cash</SelectItem>
                                <SelectItem value="Bank">Bank Account</SelectItem>
                                <SelectItem value="Credit Card">Credit Card</SelectItem>
                                <SelectItem value="Investment">Investment</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="grid gap-2">
                        <Label for="balance">Initial Balance</Label>
                        <Input id="balance" type="number" step="0.01" v-model="form.balance" />
                    </div>

                    <div class="grid gap-2">
                        <Label for="color">UI Color</Label>
                        <div class="flex gap-2 flex-wrap">
                            <button 
                                v-for="c in ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#8b5cf6']" 
                                :key="c"
                                type="button"
                                @click="form.color = c"
                                :class="['w-8 h-8 rounded-full border-2 transition-all', form.color === c ? 'border-foreground' : 'border-transparent']"
                                :style="{ backgroundColor: c }"
                            ></button>
                        </div>
                    </div>

                    <DialogFooter class="pt-4">
                        <Button type="button" variant="ghost" @click="closeModal">Cancel</Button>
                        <Button type="submit" :disabled="form.processing">
                            {{ editingAccount ? 'Save Changes' : 'Create Account' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
