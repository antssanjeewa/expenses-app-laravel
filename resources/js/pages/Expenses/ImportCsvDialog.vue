<script setup lang="ts">
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";

import { Button } from "@/components/ui/button";
import { CheckCircle2, FileSpreadsheet, Upload } from "lucide-vue-next";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogFooter,
} from "@/components/ui/dialog";

const isImportDialogOpen = ref(false);
const isDragging = ref(false);

const importForm = useForm<{ csv_file: File | null }>({ csv_file: null });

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

const submit = () => {
  importForm.post(route("expenses.import"), {
    forceFormData: true,
    onSuccess: () => {
      isImportDialogOpen.value = false;
      importForm.reset();
    },
  });
};
</script>

<template>
  <Button @click="isImportDialogOpen = true" variant="outline" size="sm">
    <Upload class="mr-2 h-4 w-4" />
    Import CSV
  </Button>

  <Dialog :open="isImportDialogOpen" @update:open="isImportDialogOpen = $event">
    <DialogContent class="sm:max-w-[480px]">
      <DialogHeader>
        <DialogTitle>Import Transactions from CSV</DialogTitle>
        <DialogDescription>
          Upload a CSV file containing your transaction rows. The file should include
          account, category, amount, date, and other matching fields.
        </DialogDescription>
      </DialogHeader>

      <form @submit.prevent="submit" class="grid gap-4 py-4">
        <div
          class="cursor-pointer rounded-xl border-2 border-dashed p-8 text-center transition-all"
          :class="
            isDragging
              ? 'border-indigo-500 bg-indigo-500/5'
              : 'border-border hover:border-indigo-400 hover:bg-accent/30'
          "
          @dragover.prevent="isDragging = true"
          @dragleave.prevent="isDragging = false"
          @drop.prevent="handleDrop"
          @click="($refs.fileInput as HTMLInputElement)?.click()"
        >
          <div v-if="!importForm.csv_file" class="space-y-3">
            <FileSpreadsheet class="mx-auto h-12 w-12 text-muted-foreground/40" />
            <div>
              <p class="text-sm font-semibold">Drop your CSV file here</p>
              <p class="mt-1 text-xs text-muted-foreground">or click to browse</p>
            </div>
          </div>
          <div v-else class="space-y-2">
            <CheckCircle2 class="mx-auto h-10 w-10 text-emerald-500" />
            <p class="text-sm font-bold text-emerald-600">
              {{ importForm.csv_file.name }}
            </p>
            <p class="text-xs text-muted-foreground">
              {{ (importForm.csv_file.size / 1024).toFixed(1) }}
              KB
            </p>
          </div>
          <input
            ref="fileInput"
            type="file"
            accept=".csv,.txt"
            class="hidden"
            @change="handleFileSelect"
          />
        </div>

        <div class="space-y-1 rounded-lg bg-accent/30 p-3 text-xs text-muted-foreground">
          <p class="font-semibold text-foreground">Expected CSV columns:</p>
          <p class="font-mono">
            account, category, currency, amount, ref_currency_amount, type, payment_type,
            note, date, transfer, payee, labels
          </p>
        </div>

        <DialogFooter class="pt-2">
          <Button
            type="button"
            variant="ghost"
            @click="
              isImportDialogOpen = false;
              importForm.reset();
            "
            >Cancel</Button
          >
          <Button type="submit" :disabled="importForm.processing || !importForm.csv_file">
            <Upload class="mr-2 h-4 w-4" />
            {{ importForm.processing ? "Importing..." : "Import" }}
          </Button>
        </DialogFooter>
      </form>
    </DialogContent>
  </Dialog>
</template>
