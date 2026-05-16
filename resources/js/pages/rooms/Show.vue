<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { edit as roomEdit, destroy as roomDestroy } from '@/routes/rooms';
import { create as bookingCreate } from '@/routes/bookings';
import { login } from '@/routes';

const props = defineProps<{
    room: {
        id: number;
        name: string;
        description: string;
        price_per_hour: number;
        capacity: number;
        images: { id: number; url: string }[];
        required_options: { id: number; name: string; description: string | null; price: number; image_url: string | null }[];
        additional_options: { id: number; name: string; description: string | null; price: number; image_url: string | null }[];
        next_available_at: string;
        bookings: { starts_at: string; ends_at: string }[];
    };
}>();

const user = computed(() => usePage().props.auth?.user as any);
const currentImageIndex = ref(0);

function prevImage() {
    currentImageIndex.value = (currentImageIndex.value - 1 + props.room.images.length) % props.room.images.length;
}

function nextImage() {
    currentImageIndex.value = (currentImageIndex.value + 1) % props.room.images.length;
}

function handleBook() {
    if (!user.value) {
        router.visit(login());
        return;
    }
    router.visit(bookingCreate({ query: { room_id: props.room.id } }));
}

function handleDelete() {
    if (confirm('Удалить это место?')) {
        router.visit(roomDestroy(props.room), { method: 'delete' });
    }
}
</script>

<template>
    <Head :title="room.name" />

    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <!-- Image gallery -->
        <div class="relative mb-8 overflow-hidden rounded-3xl bg-purple-100">
            <div v-if="room.images.length > 0" class="relative aspect-video">
                <img
                    :src="room.images[currentImageIndex].url"
                    :alt="room.name"
                    class="h-full w-full object-cover"
                />
                <button
                    v-if="room.images.length > 1"
                    @click="prevImage"
                    class="absolute top-1/2 left-4 -translate-y-1/2 rounded-full bg-white/80 p-3 shadow-lg backdrop-blur-sm transition-all hover:bg-white"
                >
                    ‹
                </button>
                <button
                    v-if="room.images.length > 1"
                    @click="nextImage"
                    class="absolute top-1/2 right-4 -translate-y-1/2 rounded-full bg-white/80 p-3 shadow-lg backdrop-blur-sm transition-all hover:bg-white"
                >
                    ›
                </button>
                <div v-if="room.images.length > 1" class="absolute bottom-4 left-1/2 flex -translate-x-1/2 gap-2">
                    <button
                        v-for="(_, i) in room.images"
                        :key="i"
                        @click="currentImageIndex = i"
                        class="h-2 w-2 rounded-full transition-all"
                        :class="i === currentImageIndex ? 'bg-white w-6' : 'bg-white/50'"
                    />
                </div>
            </div>
            <div v-else class="flex aspect-video items-center justify-center text-8xl">🏠</div>
        </div>

        <div class="grid gap-8 lg:grid-cols-3">
            <!-- Main info -->
            <div class="lg:col-span-2">
                <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-purple-900">{{ room.name }}</h1>
                        <p class="mt-1 text-purple-500">👥 До {{ room.capacity }} человек</p>
                    </div>
                    <div class="flex gap-2" v-if="user?.is_admin">
                        <Link
                            :href="roomEdit(room)"
                            class="rounded-xl border border-purple-300 px-4 py-2 text-sm font-medium text-purple-600 transition-colors hover:bg-purple-50"
                        >
                            Редактировать
                        </Link>
                        <button
                            @click="handleDelete"
                            class="rounded-xl border border-red-200 px-4 py-2 text-sm font-medium text-red-500 transition-colors hover:bg-red-50"
                        >
                            Удалить
                        </button>
                    </div>
                </div>

                <p class="mb-8 text-purple-700 leading-relaxed">{{ room.description }}</p>

                <!-- Required options -->
                <div v-if="room.required_options.length > 0" class="mb-6">
                    <h2 class="mb-3 text-lg font-semibold text-purple-900">Включено в стоимость</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="opt in room.required_options"
                            :key="opt.id"
                            class="flex items-center gap-3 rounded-xl bg-purple-50 p-3"
                        >
                            <img v-if="opt.image_url" :src="opt.image_url" :alt="opt.name" class="h-12 w-12 shrink-0 rounded-lg object-cover" />
                            <span v-else class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-purple-100 text-xl">✓</span>
                            <div class="min-w-0">
                                <div class="font-medium text-purple-900">{{ opt.name }}</div>
                                <div v-if="opt.description" class="text-xs text-purple-500 truncate">{{ opt.description }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional options -->
                <div v-if="room.additional_options.length > 0" class="mb-6">
                    <h2 class="mb-3 text-lg font-semibold text-purple-900">Дополнительные опции</h2>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div
                            v-for="opt in room.additional_options"
                            :key="opt.id"
                            class="flex items-center gap-3 rounded-xl bg-white p-3 ring-1 ring-purple-100"
                        >
                            <img v-if="opt.image_url" :src="opt.image_url" :alt="opt.name" class="h-12 w-12 shrink-0 rounded-lg object-cover" />
                            <span v-else class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-purple-50 text-xl">+</span>
                            <div class="min-w-0 flex-1">
                                <div class="font-medium text-purple-900">{{ opt.name }}</div>
                                <div v-if="opt.description" class="text-xs text-purple-500 truncate">{{ opt.description }}</div>
                            </div>
                            <span class="shrink-0 text-sm font-bold text-purple-600">+{{ opt.price }} ₽</span>
                        </div>
                    </div>
                </div>

                <!-- Bookings timeline -->
                <div v-if="room.bookings.length > 0" class="mb-6">
                    <h2 class="mb-3 text-lg font-semibold text-purple-900">Занятое время</h2>
                    <div class="space-y-2">
                        <div
                            v-for="(b, i) in room.bookings"
                            :key="i"
                            class="flex items-center gap-3 rounded-xl bg-red-50 px-4 py-2.5 text-sm"
                        >
                            <span class="text-red-400">🔒</span>
                            <span class="text-red-700">{{ b.starts_at }} — {{ b.ends_at }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking card -->
            <div>
                <div class="sticky top-24 rounded-2xl bg-white p-6 shadow-lg ring-1 ring-purple-100">
                    <div class="mb-4 text-center">
                        <div class="text-3xl font-bold text-purple-700">{{ room.price_per_hour }} ₽</div>
                        <div class="text-sm text-purple-400">за час</div>
                    </div>

                    <div class="mb-4 rounded-xl bg-purple-50 p-3 text-center">
                        <div class="text-xs text-purple-500">Ближайшее свободное время</div>
                        <div class="font-semibold text-purple-800">{{ room.next_available_at }}</div>
                    </div>

                    <button
                        @click="handleBook"
                        class="w-full rounded-xl bg-purple-600 py-3.5 font-bold text-white transition-colors hover:bg-purple-700"
                    >
                        Забронировать
                    </button>

                    <p v-if="!user" class="mt-3 text-center text-xs text-purple-400">
                        Для бронирования нужно войти
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
