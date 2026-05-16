<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { index as roomsIndex, show as roomShow } from '@/routes/rooms';

const props = defineProps<{
    canRegister: boolean;
    previewRooms: {
        id: number;
        name: string;
        description: string;
        price_per_hour: number;
        first_image_url: string | null;
    }[];
}>();

const features = [
    { icon: '☕', title: 'Безлимитные напитки', desc: 'Чай, кофе и печенье — всегда в зоне доступа' },
    { icon: '🎮', title: 'PlayStation 5', desc: 'Последнее поколение консолей для настоящих игроков' },
    { icon: '🎲', title: 'Настольные игры', desc: 'Огромная коллекция на любой вкус и компанию' },
    { icon: '🌿', title: 'Уютная атмосфера', desc: 'Место где время летит незаметно' },
];
</script>

<template>
    <Head title="Time Cafe — место где хочется быть" />

    <!-- Hero -->
    <section class="relative overflow-hidden px-4 py-24 text-center sm:px-6 lg:px-8">
        <div class="absolute inset-0 bg-linear-to-br from-purple-600 via-violet-600 to-indigo-700"></div>
        <div class="absolute inset-0 opacity-20">
            <div class="absolute -top-10 -left-10 h-64 w-64 rounded-full bg-purple-300 blur-3xl"></div>
            <div class="absolute -right-10 -bottom-10 h-80 w-80 rounded-full bg-indigo-300 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-4xl">
            <span class="mb-6 inline-block rounded-full bg-white/20 px-4 py-1.5 text-sm font-medium text-white backdrop-blur-sm">
                🕐 Твоё время — твои правила
            </span>
            <h1 class="mb-6 text-5xl font-extrabold tracking-tight text-white sm:text-6xl lg:text-7xl">
                Добро пожаловать в<br /><span class="text-yellow-300">Time Cafe</span>
            </h1>
            <p class="mx-auto mb-10 max-w-2xl text-xl text-purple-100">
                Забронируй комнату мечты — игровую, настольную или лаунж.
                Проведи время так, как хочешь ты.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <Link
                    :href="roomsIndex()"
                    class="rounded-xl bg-yellow-400 px-8 py-3.5 text-lg font-bold text-purple-900 transition-all hover:bg-yellow-300 hover:shadow-xl"
                >
                    Смотреть места
                </Link>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold text-purple-900">Что тебя ждёт?</h2>
                <p class="mt-2 text-purple-600">Всё что нужно для крутого времяпровождения — уже включено</p>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="feat in features"
                    :key="feat.title"
                    class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 transition-all hover:-translate-y-1 hover:shadow-md"
                >
                    <div class="mb-4 text-4xl">{{ feat.icon }}</div>
                    <h3 class="mb-2 font-semibold text-purple-900">{{ feat.title }}</h3>
                    <p class="text-sm text-purple-600">{{ feat.desc }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Preview Rooms -->
    <section class="bg-white px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-3xl font-bold text-purple-900">Наши места</h2>
                    <p class="mt-1 text-purple-600">Выбери подходящее и забронируй прямо сейчас</p>
                </div>
                <Link
                    :href="roomsIndex()"
                    class="rounded-xl border-2 border-purple-600 px-6 py-2.5 font-semibold text-purple-600 transition-colors hover:bg-purple-600 hover:text-white"
                >
                    Все места →
                </Link>
            </div>

            <div v-if="previewRooms.length" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <Link
                    v-for="room in previewRooms"
                    :key="room.id"
                    :href="roomShow({ room: room.id })"
                    class="group overflow-hidden rounded-2xl bg-white ring-1 ring-purple-100 transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-purple-300"
                >
                    <div class="relative h-48 overflow-hidden bg-linear-to-br from-purple-50 to-violet-100">
                        <img
                            v-if="room.first_image_url"
                            :src="room.first_image_url"
                            :alt="room.name"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                        />
                        <div v-else class="flex h-full items-center justify-center text-6xl">🏠</div>
                    </div>
                    <div class="p-5">
                        <h3 class="mb-1 text-lg font-bold text-purple-900">{{ room.name }}</h3>
                        <p class="mb-4 line-clamp-2 text-sm text-purple-500">{{ room.description }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-purple-700">{{ room.price_per_hour }} ₽/час</span>
                            <span class="rounded-lg bg-purple-600 px-3 py-1 text-sm font-medium text-white opacity-0 transition-opacity group-hover:opacity-100">
                                Подробнее
                            </span>
                        </div>
                    </div>
                </Link>
            </div>

            <div v-else class="rounded-2xl border-2 border-dashed border-purple-200 py-16 text-center">
                <div class="mb-3 text-5xl">🏠</div>
                <p class="text-purple-500">Места пока не добавлены</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl rounded-3xl bg-linear-to-r from-purple-600 to-indigo-600 p-12 text-center shadow-xl">
            <h2 class="mb-4 text-3xl font-bold text-white">Готов зависнуть?</h2>
            <p class="mb-8 text-lg text-purple-100">Зарегистрируйся и бронируй место за пару кликов</p>
            <Link
                :href="roomsIndex()"
                class="inline-block rounded-xl bg-white px-8 py-3.5 text-lg font-bold text-purple-700 transition-all hover:bg-purple-50 hover:shadow-lg"
            >
                Выбрать место
            </Link>
        </div>
    </section>
</template>
