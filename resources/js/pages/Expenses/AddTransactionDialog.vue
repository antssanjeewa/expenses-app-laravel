<script setup lang="ts">
import { Plus } from "lucide-vue-next";
import { ref } from "vue";

import { Button } from "@/components/ui/button";
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogFooter,
  DialogDescription,
} from "@/components/ui/dialog";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { useForm } from "@inertiajs/vue3";
import { Account, Category } from "@/types";

const props = defineProps<{
  accounts: Account[];
  categories: Category[];
}>();

const isDialogOpen = ref(false);

const form = useForm({
  account_id: "",
  category_id: "",
  amount: 0,
  type: "Expense",
  note: "",
  date: new Date().toISOString().split("T")[0],
  payment_type: "Cash",
  currency: "LKR",
});

const openCreateModal = () => {
  form.reset();
  form.date = new Date().toISOString().split("T")[0];
  isDialogOpen.value = true;
};

const submitTransaction = () => {
  form.post(route("expenses.store"), {
    onSuccess: () => {
      isDialogOpen.value = false;
      form.reset();
    },
  });
};
</script>
<template>
  <Button @click="openCreateModal" size="sm">
    <Plus class="mr-2 h-4 w-4" />
    Add Transaction
  </Button>

  <Dialog :open="isDialogOpen" @update:open="isDialogOpen = $event">
    <DialogContent class="sm:max-w-[500px]">
      <DialogHeader>
        <DialogTitle>Add Transaction</DialogTitle>
        <DialogDescription>
          Record a new expense or income entry to keep your financial up to date.
        </DialogDescription>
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
            <Input
              id="amount"
              type="number"
              step="0.01"
              v-model="form.amount"
              placeholder="0.00"
            />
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
                <SelectItem
                  v-for="cat in categories"
                  :key="cat.id"
                  :value="String(cat.id)"
                >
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
          <Button type="button" variant="ghost" @click="isDialogOpen = false"
            >Cancel</Button
          >
          <Button type="submit" :disabled="form.processing"> Add Transaction </Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>
