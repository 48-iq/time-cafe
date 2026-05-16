<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { edit as profileEdit } from '@/routes/profile';
import { index as adminIndex } from '@/routes/admin';
import { logout as logoutRoute } from '@/routes';
import { show as bookingShow } from '@/routes/bookings';

defineProps<{
    profile: {
        id: number;
        first_name: string;
        last_name: string;
        full_name: string;
        birth_date: string | null;
        email: string;
        avatar_url: string | null;
        role: string;
        total_visits: number;
        total_hours: number;
        bookings: {
            id: number;
            room_name: string;
            starts_at: string;
            ends_at: string;
            status: string;
            status_label: string;
            status_color: string;
        }[];
    };
}>();

function logout() {
    router.visit(logoutRoute().url, { method: 'post' });
}

const statusClasses: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800',
    approved: 'bg-green-100 text-green-800',
    rejected: 'bg-red-100 text-red-800',
    cancelled: 'bg-red-100 text-red-800',
};
</script>

<template>
    <Head title="Профиль" />

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <!-- Profile header -->
        <div class="mb-8 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-purple-100">
            <div class="h-24 bg-linear-to-r from-purple-600 to-indigo-600"></div>
            <div class="px-6 pb-6">
                <!-- Avatar row: avatar + action buttons, avatar pulled up over the bar -->
                <div class="-mt-12 flex items-end justify-between">
                    <img
                        v-if="profile.avatar_url"
                        :src="profile.avatar_url"
                        :alt="profile.full_name"
                        class="h-24 w-24 rounded-2xl border-4 border-white object-cover shadow-lg"
                    />
                    <div v-else class="flex h-24 w-24 items-center justify-center rounded-2xl border-4 border-white bg-purple-600 text-3xl font-bold text-white shadow-lg">
                        {{ profile.first_name[0] }}{{ profile.last_name[0] }}
                    </div>
                    <div class="flex flex-wrap justify-end gap-2 pb-1">
                        <Link
                            v-if="profile.role === 'admin' || profile.role === 'super_admin'"
                            :href="adminIndex()"
                            class="rounded-xl bg-purple-600 px-4 py-2 text-sm font-semibold text-white hover:bg-purple-700"
                        >
                            Панель администратора
                        </Link>
                        <Link
                            :href="profileEdit()"
                            class="rounded-xl border border-purple-200 px-4 py-2 text-sm font-medium text-purple-600 hover:bg-purple-50"
                        >
                            Редактировать
                        </Link>
                        <button
                            @click="logout"
                            class="rounded-xl border border-red-200 px-4 py-2 text-sm font-medium text-red-500 hover:bg-red-50"
                        >
                            Выйти
                        </button>
                    </div>
                </div>

                <!-- Name and email always in the white area, below the avatar -->
                <div class="mt-4">
                    <h1 class="text-2xl font-bold text-purple-900">{{ profile.full_name }}</h1>
                    <p class="text-purple-500">{{ profile.email }}</p>
                    <p v-if="profile.birth_date" class="mt-1 text-sm text-purple-400">
                        Дата рождения: {{ profile.birth_date }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Stats / Achievements -->
        <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-purple-100">
                <div class="text-3xl font-bold text-purple-700">{{ profile.total_visits }}</div>
                <div class="mt-1 text-sm text-purple-500">Посещений</div>
            </div>
            <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-purple-100">
                <div class="text-3xl font-bold text-purple-700">{{ profile.total_hours }}</div>
                <div class="mt-1 text-sm text-purple-500">Часов в кафе</div>
            </div>
            <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-purple-100">
                <div class="text-2xl">{{ profile.total_hours >= 10 ? '⭐' : '🌱' }}</div>
                <div class="mt-1 text-sm text-purple-500">{{ profile.total_hours >= 10 ? 'Постоянный гость' : 'Новичок' }}</div>
            </div>
            <div class="rounded-2xl bg-white p-5 text-center shadow-sm ring-1 ring-purple-100">
                <div class="text-2xl">{{ profile.total_visits >= 5 ? '🏆' : '🎯' }}</div>
                <div class="mt-1 text-sm text-purple-500">{{ profile.total_visits >= 5 ? 'Завсегдатай' : 'В начале пути' }}</div>
            </div>
        </div>

        <!-- Active bookings -->
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
            <div class="border-b border-purple-100 px-6 py-4">
                <h2 class="text-lg font-semibold text-purple-900">Активные брони</h2>
            </div>

            <div v-if="profile.bookings.length === 0" class="px-6 py-12 text-center">
                <div class="mb-3 text-4xl">📅</div>
                <p class="text-purple-400">Нет активных броней</p>
            </div>

            <div v-else class="divide-y divide-purple-50">
                <Link
                    v-for="booking in profile.bookings"
                    :key="booking.id"
                    :href="bookingShow(booking)"
                    class="flex items-center justify-between px-6 py-4 transition-colors hover:bg-purple-50"
                >
                    <div>
                        <div class="font-medium text-purple-900">{{ booking.room_name }}</div>
                        <div class="text-sm text-purple-500">{{ booking.starts_at }} — {{ booking.ends_at }}</div>
                    </div>
                    <span
                        class="rounded-full px-3 py-1 text-xs font-semibold"
                        :class="statusClasses[booking.status]"
                    >
                        {{ booking.status_label }}
                    </span>
                </Link>
            </div>
        </div>
    </div>
</template>
