<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Plus, Pencil, Trash2, Tag, Utensils, Car, ShoppingBag, Home, Zap, Heart, Coffee } from 'lucide-vue-next';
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
    color: string;
    icon: string;
}

const props = defineProps<{
    categories: Category[];
}>();

const isDialogOpen = ref(false);
const editingCategory = ref<Category | null>(null);

const icons = [
    { name: 'Utensils', icon: Utensils },
    { name: 'Car', icon: Car },
    { name: 'ShoppingBag', icon: ShoppingBag },
    { name: 'Home', icon: Home },
    { name: 'Zap', icon: Zap },
    { name: 'Heart', icon: Heart },
    { name: 'Coffee', icon: Coffee },
    { name: 'Tag', icon: Tag },
];

const form = useForm({
    name: '',
    type: 'Expense',
    color: '#6366f1',
    icon: 'Tag',
});

const openCreateModal = () => {
    editingCategory.value = null;
    form.reset();
    isDialogOpen.value = true;
};

const openEditModal = (category: Category) => {
    editingCategory.value = category;
    form.name = category.name;
    form.type = category.type;
    form.color = category.color;
    form.icon = category.icon;
    isDialogOpen.value = true;
};

const submit = () => {
    if (editingCategory.value) {
        form.put(route('categories.update', editingCategory.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('categories.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteCategory = (id: number) => {
    if (confirm('Are you sure you want to delete this category?')) {
        form.delete(route('categories.destroy', id));
    }
};

const closeModal = () => {
    isDialogOpen.value = false;
    form.reset();
};

const getIcon = (name: string) => {
    return icons.find(i => i.name === name)?.icon || Tag;
};
</script>

<template>
    <div>
        <Head title="Categories" />

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium">Categories</h3>
                    <p class="text-sm text-muted-foreground">Classify your transactions by category.</p>
                </div>
                <Button @click="openCreateModal" size="sm">
                    <Plus class="mr-2 h-4 w-4" />
                    Add Category
                </Button>
            </div>

            <div class="grid gap-4">
                <div 
                    v-for="category in categories" 
                    :key="category.id"
                    class="flex items-center justify-between p-4 bg-card border border-border rounded-xl shadow-sm hover:shadow-md transition-shadow"
                >
                    <div class="flex items-center gap-4">
                        <div 
                            class="p-2 rounded-lg"
                            :style="{ backgroundColor: `${category.color}20`, color: category.color }"
                        >
                            <component :is="getIcon(category.icon)" class="h-5 w-5" />
                        </div>
                        <div>
                            <h4 class="font-bold">{{ category.name }}</h4>
                            <p class="text-xs text-muted-foreground">{{ category.type }}</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <Button variant="ghost" size="icon" @click="openEditModal(category)">
                            <Pencil class="h-4 w-4 text-muted-foreground" />
                        </Button>
                        <Button variant="ghost" size="icon" @click="deleteCategory(category.id)">
                            <Trash2 class="h-4 w-4 text-destructive" />
                        </Button>
                    </div>
                </div>

                <div v-if="categories.length === 0" class="text-center py-12 border border-dashed border-border rounded-xl">
                    <Tag class="mx-auto h-12 w-12 text-muted-foreground opacity-20" />
                    <h3 class="mt-4 text-sm font-semibold">No categories found</h3>
                    <p class="mt-1 text-sm text-muted-foreground">Start by creating your first category.</p>
                    <div class="mt-6">
                        <Button @click="openCreateModal" variant="outline" size="sm">
                            <Plus class="mr-2 h-4 w-4" />
                            New Category
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <Dialog :open="isDialogOpen" @update:open="isDialogOpen = $event">
            <DialogContent class="sm:max-w-[425px]">
                <DialogHeader>
                    <DialogTitle>{{ editingCategory ? 'Edit Category' : 'Create Category' }}</DialogTitle>
                </DialogHeader>
                
                <form @submit.prevent="submit" class="grid gap-4 py-4">
                    <div class="grid gap-2">
                        <Label for="name">Category Name</Label>
                        <Input id="name" v-model="form.name" placeholder="e.g. Food & Drinks" />
                    </div>
                    
                    <div class="grid gap-2">
                        <Label for="type">Category Type</Label>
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
                        <Label>Icon</Label>
                        <div class="flex gap-2 flex-wrap">
                            <button 
                                v-for="iconItem in icons" 
                                :key="iconItem.name"
                                type="button"
                                @click="form.icon = iconItem.name"
                                :class="['p-2 rounded-lg border-2 transition-all', form.icon === iconItem.name ? 'border-primary bg-primary/10' : 'border-transparent bg-muted/50']"
                            >
                                <component :is="iconItem.icon" class="h-5 w-5" />
                            </button>
                        </div>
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
                            {{ editingCategory ? 'Save Changes' : 'Create Category' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
