<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { home, login, register } from '@/routes';
import { show as profileShow } from '@/routes/profile';
import { index as adminIndex } from '@/routes/admin';

const page = usePage();
const user = computed(() => page.props.auth?.user as any);
</script>

<template>
    <div class="min-h-screen bg-gradient-to-br from-purple-50 to-violet-50">
        <header class="sticky top-0 z-50 border-b border-purple-100 bg-white/80 backdrop-blur-sm">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <Link :href="home()" class="text-xl font-bold text-purple-700 transition-colors hover:text-purple-900">
                    Time Cafe
                </Link>

                <nav class="flex items-center gap-4">
                    <template v-if="user">
                        <Link
                            v-if="user.is_admin"
                            :href="adminIndex()"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-purple-600 transition-colors hover:bg-purple-50 hover:text-purple-800"
                        >
                            Панель администратора
                        </Link>
                        <Link
                            :href="profileShow()"
                            class="flex items-center gap-2 rounded-full border-2 border-purple-200 bg-purple-50 px-3 py-1.5 text-sm font-medium text-purple-700 transition-all hover:border-purple-400 hover:bg-purple-100"
                        >
                            <img
                                v-if="user.avatar_url"
                                :src="user.avatar_url"
                                :alt="user.full_name"
                                class="h-6 w-6 rounded-full object-cover"
                            />
                            <span v-else class="flex h-6 w-6 items-center justify-center rounded-full bg-purple-600 text-xs font-bold text-white">
                                {{ user.first_name?.[0] }}{{ user.last_name?.[0] }}
                            </span>
                            <span class="hidden sm:inline">{{ user.first_name }}</span>
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login()"
                            class="rounded-lg px-4 py-2 text-sm font-medium text-purple-600 transition-colors hover:text-purple-800"
                        >
                            Войти
                        </Link>
                        <Link
                            :href="register()"
                            class="rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-purple-700"
                        >
                            Регистрация
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>
