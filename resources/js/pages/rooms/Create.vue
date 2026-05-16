<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { store as roomStore } from '@/routes/rooms';
import { index as adminIndex } from '@/routes/admin';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

const props = defineProps<{
    options: { id: number; name: string; price: number }[];
}>();

const requiredOptionIds = ref<number[]>([]);
const additionalOptionIds = ref<number[]>([]);
const addFileInput = ref<HTMLInputElement | null>(null);

interface ImageItem { file: File; preview: string }
const imageItems = ref<ImageItem[]>([]);
const replaceInputs: (HTMLInputElement | null)[] = [];

const form = useForm({
    name: '',
    description: '',
    price_per_hour: '' as string | number,
    capacity: '' as string | number,
    required_options: [] as number[],
    additional_options: [] as number[],
    images: [] as File[],
});

function syncFormImages() {
    form.images = imageItems.value.map(i => i.file);
}

function onAddFiles(e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (!files) return;
    for (const file of Array.from(files)) {
        imageItems.value.push({ file, preview: URL.createObjectURL(file) });
    }
    syncFormImages();
    (e.target as HTMLInputElement).value = '';
}

function removeImage(index: number) {
    URL.revokeObjectURL(imageItems.value[index].preview);
    imageItems.value.splice(index, 1);
    replaceInputs.splice(index, 1);
    syncFormImages();
}

function onReplace(index: number, e: Event) {
    const files = (e.target as HTMLInputElement).files;
    if (!files || !files[0]) return;
    URL.revokeObjectURL(imageItems.value[index].preview);
    imageItems.value[index] = { file: files[0], preview: URL.createObjectURL(files[0]) };
    syncFormImages();
    (e.target as HTMLInputElement).value = '';
}

function triggerReplace(index: number) {
    replaceInputs[index]?.click();
}

function toggleOption(id: number, type: 'required' | 'additional') {
    const list = type === 'required' ? requiredOptionIds : additionalOptionIds;
    const other = type === 'required' ? additionalOptionIds : requiredOptionIds;
    other.value = other.value.filter(o => o !== id);
    const idx = list.value.indexOf(id);
    if (idx === -1) {
        list.value.push(id);
    } else {
        list.value.splice(idx, 1);
    }
}

function submit() {
    form.required_options = requiredOptionIds.value;
    form.additional_options = additionalOptionIds.value;
    form.post(roomStore().url, { forceFormData: true });
}
</script>

<template>
    <Head title="Создать место" />

    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-900">Новое место</h1>
            <p class="mt-1 text-purple-500">Заполни информацию о комнате</p>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-5">
                <div class="grid gap-2">
                    <Label for="name" class="text-purple-900">Название</Label>
                    <Input id="name" v-model="form.name" type="text" placeholder="Например: Игровая комната" required />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="description" class="text-purple-900">Описание</Label>
                    <textarea
                        id="description" v-model="form.description"
                        placeholder="Расскажи о комнате..."
                        required rows="4"
                        class="rounded-xl border border-purple-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 resize-none w-full"
                    ></textarea>
                    <InputError :message="form.errors.description" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="price_per_hour" class="text-purple-900">Цена (₽/час)</Label>
                        <Input id="price_per_hour" v-model="form.price_per_hour" type="number" min="0" placeholder="800" required />
                        <InputError :message="form.errors.price_per_hour" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="capacity" class="text-purple-900">Вместимость</Label>
                        <Input id="capacity" v-model="form.capacity" type="number" min="1" max="100" placeholder="10" required />
                        <InputError :message="form.errors.capacity" />
                    </div>
                </div>

                <div class="grid gap-3">
                    <Label class="text-purple-900">Фотографии</Label>

                    <input ref="addFileInput" type="file" multiple accept="image/*" class="hidden" @change="onAddFiles" />

                    <button
                        type="button"
                        @click="addFileInput?.click()"
                        class="flex items-center gap-2 rounded-xl border-2 border-dashed border-purple-200 px-4 py-3 text-sm text-purple-500 hover:border-purple-400 hover:text-purple-700 transition-colors"
                    >
                        <span class="text-lg">+</span> Добавить фото
                    </button>

                    <div v-if="imageItems.length" class="grid grid-cols-3 gap-3">
                        <div v-for="(item, i) in imageItems" :key="i">
                            <input
                                :ref="(el) => { replaceInputs[i] = el as HTMLInputElement }"
                                type="file" accept="image/*" class="hidden"
                                @change="onReplace(i, $event)"
                            />
                            <img :src="item.preview" class="aspect-square rounded-xl object-cover w-full" />
                            <div class="flex gap-1 mt-1">
                                <button
                                    type="button"
                                    @click="triggerReplace(i)"
                                    class="flex-1 rounded-lg bg-purple-100 px-2 py-1 text-xs text-purple-700 hover:bg-purple-200 transition-colors"
                                >Заменить</button>
                                <button
                                    type="button"
                                    @click="removeImage(i)"
                                    class="flex-1 rounded-lg bg-red-50 px-2 py-1 text-xs text-red-500 hover:bg-red-100 transition-colors"
                                >Удалить</button>
                            </div>
                        </div>
                    </div>

                    <InputError :message="form.errors['images.0']" />
                </div>
            </div>

            <div v-if="props.options.length" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-4">
                <h2 class="font-semibold text-purple-900">Опции комнаты</h2>
                <div
                    v-for="opt in props.options" :key="opt.id"
                    class="flex items-center justify-between rounded-xl p-3 ring-1 transition-all"
                    :class="{
                        'ring-purple-500 bg-purple-50': requiredOptionIds.includes(opt.id) || additionalOptionIds.includes(opt.id),
                        'ring-purple-100 hover:ring-purple-200': !requiredOptionIds.includes(opt.id) && !additionalOptionIds.includes(opt.id),
                    }"
                >
                    <div>
                        <div class="font-medium text-purple-900">{{ opt.name }}</div>
                        <div class="text-xs text-purple-500">{{ opt.price > 0 ? `+${opt.price} ₽` : 'бесплатно' }}</div>
                    </div>
                    <div class="flex gap-2">
                        <button
                            type="button"
                            @click="toggleOption(opt.id, 'required')"
                            class="rounded-lg px-3 py-1 text-xs font-medium transition-colors"
                            :class="requiredOptionIds.includes(opt.id) ? 'bg-purple-600 text-white' : 'bg-purple-100 text-purple-700 hover:bg-purple-200'"
                        >Включено</button>
                        <button
                            type="button"
                            @click="toggleOption(opt.id, 'additional')"
                            class="rounded-lg px-3 py-1 text-xs font-medium transition-colors"
                            :class="additionalOptionIds.includes(opt.id) ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-700 hover:bg-indigo-200'"
                        >Доп.</button>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <Button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700" :disabled="form.processing">
                    <Spinner v-if="form.processing" />
                    Создать место
                </Button>
                <a :href="adminIndex()" class="rounded-xl border border-purple-200 px-5 py-2.5 text-sm font-medium text-purple-600 hover:bg-purple-50 flex items-center">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</template>
