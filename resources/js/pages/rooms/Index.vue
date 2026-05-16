<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { show as roomShow, create as roomCreate } from '@/routes/rooms';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{
    rooms: {
        id: number;
        name: string;
        description: string;
        price_per_hour: number;
        capacity: number;
        first_image_url: string | null;
        next_available_at: string;
    }[];
}>();

const user = computed(() => usePage().props.auth?.user as any);
</script>

<template>
    <Head title="Места" />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-3xl font-bold text-purple-900">Наши места</h1>
                <p class="mt-1 text-purple-600">Выбери идеальную комнату для своего отдыха</p>
            </div>
            <Link
                v-if="user?.is_admin"
                :href="roomCreate()"
                class="rounded-xl bg-purple-600 px-5 py-2.5 font-semibold text-white transition-colors hover:bg-purple-700"
            >
                + Создать место
            </Link>
        </div>

        <div v-if="rooms.length === 0" class="py-20 text-center">
            <div class="mb-4 text-6xl">🏠</div>
            <h2 class="mb-2 text-xl font-semibold text-purple-800">Мест пока нет</h2>
            <p class="text-purple-500">Администраторы скоро добавят комнаты</p>
        </div>

        <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <Link
                v-for="room in rooms"
                :key="room.id"
                :href="roomShow(room)"
                class="group overflow-hidden rounded-2xl bg-white ring-1 ring-purple-100 transition-all hover:-translate-y-1 hover:shadow-xl hover:ring-purple-300"
            >
                <div class="relative aspect-video overflow-hidden bg-purple-100">
                    <img
                        v-if="room.first_image_url"
                        :src="room.first_image_url"
                        :alt="room.name"
                        class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                    />
                    <div v-else class="flex h-full items-center justify-center text-6xl">🏠</div>
                </div>
                <div class="p-5">
                    <h3 class="mb-1 text-xl font-bold text-purple-900">{{ room.name }}</h3>
                    <p class="mb-4 line-clamp-2 text-sm text-purple-600">{{ room.description }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-bold text-purple-700">{{ room.price_per_hour }} ₽/час</span>
                        <div class="text-right">
                            <div class="text-xs text-purple-400">Свободно с</div>
                            <div class="text-sm font-medium text-purple-700">{{ room.next_available_at }}</div>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs text-purple-400">
                        <span>👥</span>
                        <span>До {{ room.capacity }} человек</span>
                    </div>
                </div>
            </Link>
        </div>
    </div>
</template>
