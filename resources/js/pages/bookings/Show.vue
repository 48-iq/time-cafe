<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { show as roomShow } from '@/routes/rooms';
import { cancel as bookingCancel, approve as bookingApprove, reject as bookingReject } from '@/routes/bookings';

const props = defineProps<{
    booking: {
        id: number;
        status: string;
        status_label: string;
        status_color: string;
        starts_at: string;
        ends_at: string;
        people_count: number;
        total_price: number;
        notes: string | null;
        duration_hours: number;
        room: { id: number; name: string; first_image_url: string | null };
        options: { name: string; price: number }[];
        user: { full_name: string; email: string };
    };
}>();

const user = computed(() => usePage().props.auth?.user as any);

const statusClasses: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
    cancelled: 'bg-red-100 text-red-800',
};

function handleCancel() {
    if (confirm('Отменить бронирование?')) {
        router.visit(bookingCancel(props.booking), { method: 'post' });
    }
}
function handleApprove() {
    router.visit(bookingApprove(props.booking), { method: 'post', preserveScroll: true });
}
function handleReject() {
    if (confirm('Отклонить бронирование?')) {
        router.visit(bookingReject(props.booking), { method: 'post', preserveScroll: true });
    }
}
</script>

<template>
    <Head :title="`Бронь #${booking.id}`" />

    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-purple-900">Бронирование #{{ booking.id }}</h1>
                <p class="mt-1 text-purple-500">{{ booking.room.name }}</p>
            </div>
            <span class="rounded-full px-4 py-1.5 text-sm font-semibold" :class="statusClasses[booking.status]">
                {{ booking.status_label }}
            </span>
        </div>

        <div class="space-y-4">
            <!-- Room card -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
                <div class="flex items-center gap-4 p-5">
                    <div class="h-16 w-16 shrink-0 overflow-hidden rounded-xl bg-purple-100">
                        <img v-if="booking.room.first_image_url" :src="booking.room.first_image_url" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full items-center justify-center text-2xl">🏠</div>
                    </div>
                    <div>
                        <div class="font-semibold text-purple-900">{{ booking.room.name }}</div>
                        <Link :href="roomShow(booking.room)" class="text-sm text-purple-500 hover:underline">
                            Перейти к месту →
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Details -->
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-4">
                <h2 class="font-semibold text-purple-900">Детали брони</h2>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <div class="text-purple-400">Начало</div>
                        <div class="font-medium text-purple-900">{{ booking.starts_at }}</div>
                    </div>
                    <div>
                        <div class="text-purple-400">Конец</div>
                        <div class="font-medium text-purple-900">{{ booking.ends_at }}</div>
                    </div>
                    <div>
                        <div class="text-purple-400">Длительность</div>
                        <div class="font-medium text-purple-900">{{ booking.duration_hours }} ч.</div>
                    </div>
                    <div>
                        <div class="text-purple-400">Количество человек</div>
                        <div class="font-medium text-purple-900">{{ booking.people_count }}</div>
                    </div>
                </div>

                <div v-if="booking.notes" class="rounded-xl bg-purple-50 p-3">
                    <div class="text-xs text-purple-400">Примечания</div>
                    <div class="text-sm text-purple-800">{{ booking.notes }}</div>
                </div>
            </div>

            <!-- User (admin only) -->
            <div v-if="user?.is_admin" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-2">
                <h2 class="font-semibold text-purple-900">Гость</h2>
                <div class="text-purple-900">{{ booking.user.full_name }}</div>
                <div class="text-sm text-purple-500">{{ booking.user.email }}</div>
            </div>

            <!-- Options -->
            <div v-if="booking.options.length" class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-3">
                <h2 class="font-semibold text-purple-900">Опции</h2>
                <div v-for="opt in booking.options" :key="opt.name" class="flex items-center justify-between text-sm">
                    <span class="text-purple-800">{{ opt.name }}</span>
                    <span class="font-medium text-purple-600">{{ opt.price > 0 ? `+${opt.price} ₽` : 'включено' }}</span>
                </div>
            </div>

            <!-- Total -->
            <div class="rounded-2xl bg-purple-600 p-5 text-white">
                <div class="flex items-center justify-between">
                    <span class="text-purple-200">Итого</span>
                    <span class="text-2xl font-bold">{{ booking.total_price }} ₽</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap gap-3">
                <button
                    v-if="booking.status === 'pending' || booking.status === 'approved'"
                    @click="handleCancel"
                    class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-medium text-red-500 hover:bg-red-50"
                >
                    Отменить бронь
                </button>
                <template v-if="user?.is_admin && booking.status === 'pending'">
                    <button @click="handleApprove" class="rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                        Подтвердить
                    </button>
                    <button @click="handleReject" class="rounded-xl bg-red-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-600">
                        Отклонить
                    </button>
                </template>
            </div>
        </div>
    </div>
</template>
