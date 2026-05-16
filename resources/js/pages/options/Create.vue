<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { store as optionStore } from '@/routes/options';
import { index as adminIndex } from '@/routes/admin';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

const imagePreview = ref<string | null>(null);
const fileInput = ref<HTMLInputElement | null>(null);

const form = useForm({
    name: '',
    description: '',
    price: '' as string | number,
    image: null as File | null,
});

function onFileChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (!file) return;
    form.image = file;
    imagePreview.value = URL.createObjectURL(file);
}

function removeImage() {
    if (imagePreview.value) URL.revokeObjectURL(imagePreview.value);
    imagePreview.value = null;
    form.image = null;
    if (fileInput.value) fileInput.value.value = '';
}

function submit() {
    form.post(optionStore().url, { forceFormData: true });
}
</script>

<template>
    <Head title="Создать опцию" />

    <div class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-900">Новая опция</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-5">
                <div class="grid gap-2">
                    <Label for="name" class="text-purple-900">Название</Label>
                    <Input id="name" v-model="form.name" type="text" placeholder="Например: PlayStation 5" required />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="description" class="text-purple-900">Описание</Label>
                    <textarea
                        id="description" v-model="form.description"
                        placeholder="Описание опции..."
                        rows="3"
                        class="resize-none rounded-xl border border-purple-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 w-full"
                    ></textarea>
                    <InputError :message="form.errors.description" />
                </div>

                <div class="grid gap-2">
                    <Label for="price" class="text-purple-900">Цена (₽, 0 = бесплатно)</Label>
                    <Input id="price" v-model="form.price" type="number" min="0" placeholder="0" required />
                    <InputError :message="form.errors.price" />
                </div>

                <div class="grid gap-3">
                    <Label class="text-purple-900">Фото</Label>
                    <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="onFileChange" />

                    <div v-if="imagePreview" class="relative w-40">
                        <img :src="imagePreview" class="aspect-square w-full rounded-xl object-cover" />
                        <button
                            type="button"
                            @click="removeImage"
                            class="absolute top-1 right-1 rounded-full bg-white/90 p-1 text-xs text-red-500 shadow"
                        >✕</button>
                        <button
                            type="button"
                            @click="fileInput?.click()"
                            class="mt-1 w-full rounded-lg bg-purple-100 py-1 text-xs text-purple-700 hover:bg-purple-200 transition-colors"
                        >Заменить</button>
                    </div>

                    <button
                        v-else
                        type="button"
                        @click="fileInput?.click()"
                        class="flex items-center gap-2 rounded-xl border-2 border-dashed border-purple-200 px-4 py-3 text-sm text-purple-500 hover:border-purple-400 hover:text-purple-700 transition-colors"
                    >
                        <span class="text-lg">+</span> Добавить фото
                    </button>

                    <InputError :message="form.errors.image" />
                </div>
            </div>

            <div class="flex gap-3">
                <Button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700" :disabled="form.processing">
                    <Spinner v-if="form.processing" />
                    Создать
                </Button>
                <a :href="adminIndex()" class="flex items-center rounded-xl border border-purple-200 px-5 py-2.5 text-sm font-medium text-purple-600 hover:bg-purple-50">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</template>
