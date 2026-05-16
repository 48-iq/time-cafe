<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { edit as optionEdit, destroy as optionDestroy } from '@/routes/options';
import { index as adminIndex } from '@/routes/admin';

const props = defineProps<{
    option: { id: number; name: string; description: string | null; price: number; image_url: string | null };
}>();

const user = computed(() => usePage().props.auth?.user as any);

function handleDelete() {
    if (confirm('Удалить опцию?')) {
        router.visit(optionDestroy(props.option), { method: 'delete' });
    }
}
</script>

<template>
    <Head :title="option.name" />

    <div class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
            <img
                v-if="option.image_url"
                :src="option.image_url"
                :alt="option.name"
                class="h-48 w-full object-cover"
            />
            <div class="p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-purple-900">{{ option.name }}</h1>
                        <p v-if="option.description" class="mt-2 text-purple-600">{{ option.description }}</p>
                    </div>
                    <div class="shrink-0 text-2xl font-bold text-purple-700">
                        {{ option.price > 0 ? `${option.price} ₽` : 'Бесплатно' }}
                    </div>
                </div>
            </div>
        </div>

        <div v-if="user?.is_admin" class="flex gap-3">
            <Link
                :href="optionEdit(option)"
                class="rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700"
            >
                Редактировать
            </Link>
            <button
                @click="handleDelete"
                class="rounded-xl border border-red-200 px-5 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50"
            >
                Удалить
            </button>
            <Link :href="adminIndex({ query: { tab: 'options' } })" class="rounded-xl border border-purple-200 px-5 py-2.5 text-sm font-medium text-purple-600 hover:bg-purple-50">
                Назад
            </Link>
        </div>
    </div>
</template>
