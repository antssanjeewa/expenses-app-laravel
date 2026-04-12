<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Hash } from 'lucide-vue-next';
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { 
    Dialog, 
    DialogContent, 
    DialogHeader, 
    DialogTitle, 
    DialogFooter 
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

interface UserLabel {
    id: number;
    name: string;
    color: string;
}

const props = defineProps<{
    labels: UserLabel[];
}>();

const isDialogOpen = ref(false);
const editingLabel = ref<UserLabel | null>(null);

const form = useForm({
    name: '',
    color: '#6366f1',
});

const openCreateModal = () => {
    editingLabel.value = null;
    form.reset();
    isDialogOpen.value = true;
};

const openEditModal = (label: UserLabel) => {
    editingLabel.value = label;
    form.name = label.name;
    form.color = label.color;
    isDialogOpen.value = true;
};

const submit = () => {
    if (editingLabel.value) {
        form.put(route('labels.update', editingLabel.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('labels.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteLabel = (id: number) => {
    if (confirm('Are you sure you want to delete this label?')) {
        form.delete(route('labels.destroy', id));
    }
};

const closeModal = () => {
    isDialogOpen.value = false;
    form.reset();
};
</script>

<template>
    <div>
        <Head title="Labels" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium">Labels</h3>
                    <p class="text-sm text-muted-foreground">Add custom tags to your transactions.</p>
                </div>
                <Button @click="openCreateModal" size="sm">
                    <Plus class="mr-2 h-4 w-4" />
                    Add Label
                </Button>
            </div>

            <div class="grid gap-4">
                <div 
                    v-for="label in labels" 
                    :key="label.id"
                    class="flex items-center justify-between p-4 bg-card border border-border rounded-xl shadow-sm hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div 
                            class="p-2 rounded-lg"
                            :style="{ backgroundColor: `${label.color}20`, color: label.color }"
                        >
                            <Hash class="h-5 w-5" />
                        </div>
                        <h4 class="font-bold">{{ label.name }}</h4>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <Button variant="ghost" size="icon" @click="openEditModal(label)">
                            <Pencil class="h-4 w-4 text-muted-foreground" />
                        </Button>
                        <Button variant="ghost" size="icon" @click="deleteLabel(label.id)">
                            <Trash2 class="h-4 w-4 text-destructive" />
                        </Button>
                    </div>
                </div>

                <div v-if="labels.length === 0" class="text-center py-12 border border-dashed border-border rounded-xl">
                    <Hash class="mx-auto h-12 w-12 text-muted-foreground opacity-20" />
                    <h3 class="mt-4 text-sm font-semibold">No labels found</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Organize your records with custom labels.</p>
                    <div class="mt-6">
                        <Button @click="openCreateModal" variant="outline" size="sm">
                            <Plus class="mr-2 h-4 w-4" />
                            New Label
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <Dialog :open="isDialogOpen" @update:open="isDialogOpen = $event">
            <DialogContent class="sm:max-w-[425px]">
                <DialogHeader>
                    <DialogTitle>{{ editingLabel ? 'Edit Label' : 'Create Label' }}</DialogTitle>
                </DialogHeader>
                
                <form @submit.prevent="submit" class="grid gap-4 py-4">
                    <div class="grid gap-2">
                        <Label for="name">Label Name</Label>
                        <Input id="name" v-model="form.name" placeholder="e.g. Personal, Business" />
                    </div>
                    
                    <div class="grid gap-2">
                        <Label>Color</Label>
                        <div class="flex gap-2 flex-wrap">
                            <button 
                                v-for="c in ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#8b5cf6', '#22d3ee', '#fbbf24']" 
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
                            {{ editingLabel ? 'Save Changes' : 'Create Label' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
