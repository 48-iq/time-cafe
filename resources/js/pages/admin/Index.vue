<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { show as roomShow, create as roomCreate } from '@/routes/rooms';
import { show as optionShow, create as optionCreate } from '@/routes/options';
import { show as bookingShow } from '@/routes/bookings';
import { block as userBlock, role as userRole } from '@/routes/admin/users';

const props = defineProps<{
    currentUser: { id: number; role: string };
    users: { id: number; full_name: string; email: string; role: string; is_blocked: boolean }[];
    options: { id: number; name: string; price: number; description: string | null; image_url: string | null }[];
    rooms: { id: number; name: string; price_per_hour: number; first_image_url: string | null; bookings_count: number }[];
    bookings: {
        id: number; status: string; status_label: string; status_color: string;
        starts_at: string; ends_at: string; people_count: number; total_price: number;
        user_name: string; user_email: string; room_name: string;
    }[];
}>();

const activeTab = ref<'users' | 'options' | 'rooms' | 'bookings'>('users');
const userSearch = ref('');
const optionSearch = ref('');
const roomSearch = ref('');
const bookingSearch = ref('');
const bookingFilter = ref('all');

const filteredUsers = computed(() =>
    props.users.filter(u =>
        u.full_name.toLowerCase().includes(userSearch.value.toLowerCase()) ||
        u.email.toLowerCase().includes(userSearch.value.toLowerCase())
    )
);

const filteredOptions = computed(() =>
    props.options.filter(o => o.name.toLowerCase().includes(optionSearch.value.toLowerCase()))
);

const filteredRooms = computed(() =>
    props.rooms.filter(r => r.name.toLowerCase().includes(roomSearch.value.toLowerCase()))
);

const filteredBookings = computed(() => {
    let list = props.bookings;
    if (bookingFilter.value !== 'all') {
        list = list.filter(b => b.status === bookingFilter.value);
    }
    if (bookingSearch.value) {
        list = list.filter(b =>
            b.user_name.toLowerCase().includes(bookingSearch.value.toLowerCase()) ||
            b.user_email.toLowerCase().includes(bookingSearch.value.toLowerCase()) ||
            b.room_name.toLowerCase().includes(bookingSearch.value.toLowerCase())
        );
    }
    return list;
});

const bookingStatusColors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 border-yellow-200',
    approved: 'bg-green-100 text-green-800 border-green-200',
    rejected: 'bg-red-100 text-red-800 border-red-200',
    cancelled: 'bg-red-100 text-red-800 border-red-200',
};

const roleLabels: Record<string, string> = {
    user: 'Пользователь',
    admin: 'Администратор',
    super_admin: 'Супер-админ',
};

function handleBlock(user: { id: number; is_blocked: boolean }) {
    if (confirm(user.is_blocked ? 'Разблокировать пользователя?' : 'Заблокировать пользователя?')) {
        router.visit(userBlock(user), { method: 'post', preserveScroll: true });
    }
}

function handleRoleChange(user: { id: number }, role: string) {
    router.visit(userRole(user), { method: 'post', data: { role }, preserveScroll: true });
}

const canChangeRole = (user: { id: number; role: string }) =>
    props.currentUser.role === 'super_admin' &&
    user.role !== 'super_admin' &&
    user.id !== props.currentUser.id;

const tabs = [
    { key: 'users', label: 'Пользователи' },
    { key: 'options', label: 'Опции' },
    { key: 'rooms', label: 'Места' },
    { key: 'bookings', label: 'Брони' },
] as const;
</script>

<template>
    <Head title="Панель администратора" />

    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-900">Панель администратора</h1>
        </div>

        <!-- Tabs -->
        <div class="mb-6 flex gap-1 rounded-2xl bg-purple-100 p-1">
            <button
                v-for="tab in tabs"
                :key="tab.key"
                @click="activeTab = tab.key"
                class="flex-1 rounded-xl py-2.5 text-sm font-medium transition-all"
                :class="activeTab === tab.key ? 'bg-white text-purple-900 shadow-sm' : 'text-purple-600 hover:text-purple-900'"
            >
                {{ tab.label }}
            </button>
        </div>

        <!-- Users tab -->
        <div v-if="activeTab === 'users'" class="space-y-4">
            <input
                v-model="userSearch"
                type="text"
                placeholder="Поиск по имени или email..."
                class="w-full rounded-xl border border-purple-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-400 focus:ring-2 focus:ring-purple-100"
            />
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
                <div v-if="filteredUsers.length === 0" class="py-12 text-center text-purple-400">
                    Пользователей не найдено
                </div>
                <div v-else class="divide-y divide-purple-50">
                    <div
                        v-for="user in filteredUsers"
                        :key="user.id"
                        class="flex items-center justify-between px-5 py-4"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="font-medium text-purple-900">{{ user.full_name }}</span>
                                <span class="rounded-full bg-purple-100 px-2 py-0.5 text-xs text-purple-600">
                                    {{ roleLabels[user.role] }}
                                </span>
                                <span v-if="user.is_blocked" class="rounded-full bg-red-100 px-2 py-0.5 text-xs text-red-600">
                                    Заблокирован
                                </span>
                            </div>
                            <div class="text-sm text-purple-400">{{ user.email }}</div>
                        </div>
                        <div class="ml-4 flex items-center gap-2">
                            <button
                                v-if="user.role !== 'super_admin' && user.id !== currentUser.id"
                                @click="handleBlock(user)"
                                class="rounded-lg px-3 py-1.5 text-xs font-medium transition-colors"
                                :class="user.is_blocked
                                    ? 'bg-green-50 text-green-600 hover:bg-green-100'
                                    : 'bg-red-50 text-red-500 hover:bg-red-100'"
                            >
                                {{ user.is_blocked ? 'Разблокировать' : 'Заблокировать' }}
                            </button>
                            <div class="relative" v-if="canChangeRole(user)">
                                <select
                                    @change="handleRoleChange(user, ($event.target as HTMLSelectElement).value)"
                                    :value="user.role"
                                    class="rounded-lg border border-purple-200 px-2 py-1.5 text-xs text-purple-700 outline-none focus:border-purple-400"
                                >
                                    <option value="user">Пользователь</option>
                                    <option value="admin">Администратор</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Options tab -->
        <div v-if="activeTab === 'options'" class="space-y-4">
            <div class="flex gap-3">
                <input
                    v-model="optionSearch"
                    type="text"
                    placeholder="Поиск по названию..."
                    class="flex-1 rounded-xl border border-purple-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-400"
                />
                <Link :href="optionCreate()" class="rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">
                    + Создать опцию
                </Link>
            </div>
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
                <div v-if="filteredOptions.length === 0" class="py-12 text-center text-purple-400">Опций не найдено</div>
                <div v-else class="divide-y divide-purple-50">
                    <Link
                        v-for="opt in filteredOptions"
                        :key="opt.id"
                        :href="optionShow(opt)"
                        class="flex items-center gap-4 px-5 py-4 transition-colors hover:bg-purple-50"
                    >
                        <img v-if="opt.image_url" :src="opt.image_url" :alt="opt.name" class="h-12 w-12 shrink-0 rounded-xl object-cover" />
                        <span v-else class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-2xl">🎮</span>
                        <div class="flex-1 min-w-0">
                            <div class="font-medium text-purple-900">{{ opt.name }}</div>
                            <div v-if="opt.description" class="text-sm text-purple-400 truncate">{{ opt.description }}</div>
                        </div>
                        <span class="shrink-0 font-semibold text-purple-700">{{ opt.price > 0 ? `${opt.price} ₽` : 'Бесплатно' }}</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Rooms tab -->
        <div v-if="activeTab === 'rooms'" class="space-y-4">
            <div class="flex gap-3">
                <input
                    v-model="roomSearch"
                    type="text"
                    placeholder="Поиск по названию..."
                    class="flex-1 rounded-xl border border-purple-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-400"
                />
                <Link :href="roomCreate()" class="rounded-xl bg-purple-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">
                    + Создать место
                </Link>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div v-if="filteredRooms.length === 0" class="col-span-full py-12 text-center text-purple-400">Мест не найдено</div>
                <Link
                    v-for="room in filteredRooms"
                    :key="room.id"
                    :href="roomShow(room)"
                    class="overflow-hidden rounded-2xl bg-white ring-1 ring-purple-100 transition-all hover:shadow-md hover:ring-purple-300"
                >
                    <div class="aspect-video overflow-hidden bg-purple-100">
                        <img v-if="room.first_image_url" :src="room.first_image_url" :alt="room.name" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full items-center justify-center text-4xl">🏠</div>
                    </div>
                    <div class="p-4">
                        <div class="font-semibold text-purple-900">{{ room.name }}</div>
                        <div class="mt-1 flex items-center justify-between text-sm">
                            <span class="text-purple-600">{{ room.price_per_hour }} ₽/час</span>
                            <span class="text-purple-400">{{ room.bookings_count }} броней</span>
                        </div>
                    </div>
                </Link>
            </div>
        </div>

        <!-- Bookings tab -->
        <div v-if="activeTab === 'bookings'" class="space-y-4">
            <div class="flex flex-wrap gap-3">
                <input
                    v-model="bookingSearch"
                    type="text"
                    placeholder="Поиск по имени, email, месту..."
                    class="flex-1 rounded-xl border border-purple-200 bg-white px-4 py-2.5 text-sm text-gray-900 outline-none placeholder:text-purple-300 focus:border-purple-400"
                />
                <select
                    v-model="bookingFilter"
                    class="rounded-xl border border-purple-200 px-4 py-2.5 text-sm text-purple-700 outline-none focus:border-purple-400"
                >
                    <option value="all">Все статусы</option>
                    <option value="pending">На рассмотрении</option>
                    <option value="approved">Подтверждённые</option>
                    <option value="rejected">Отклонённые</option>
                    <option value="cancelled">Отменённые</option>
                </select>
            </div>

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-purple-100">
                <div v-if="filteredBookings.length === 0" class="py-12 text-center text-purple-400">Броней не найдено</div>
                <div v-else class="divide-y divide-purple-50">
                    <Link
                        v-for="booking in filteredBookings"
                        :key="booking.id"
                        :href="bookingShow(booking)"
                        class="flex items-center justify-between px-5 py-4 transition-colors hover:bg-purple-50"
                        :class="{
                            'border-l-4 border-yellow-400': booking.status === 'pending',
                            'border-l-4 border-green-400': booking.status === 'approved',
                            'border-l-4 border-red-400': booking.status === 'rejected' || booking.status === 'cancelled',
                        }"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-medium text-purple-900">{{ booking.user_name }}</span>
                                <span class="text-purple-400">·</span>
                                <span class="text-sm text-purple-600">{{ booking.room_name }}</span>
                            </div>
                            <div class="text-sm text-purple-400">{{ booking.user_email }}</div>
                            <div class="text-xs text-purple-400">{{ booking.starts_at }} — {{ booking.ends_at }} · {{ booking.people_count }} чел.</div>
                        </div>
                        <div class="ml-4 flex flex-col items-end gap-1">
                            <span
                                class="rounded-full border px-2.5 py-0.5 text-xs font-semibold"
                                :class="bookingStatusColors[booking.status]"
                            >
                                {{ booking.status_label }}
                            </span>
                            <span class="text-sm font-bold text-purple-700">{{ booking.total_price }} ₽</span>
                        </div>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
