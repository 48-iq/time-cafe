<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center bg-linear-to-br from-purple-50 to-violet-100 p-6 md:p-10">
        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <Link :href="home()" class="flex flex-col items-center gap-2">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-600 text-2xl font-black text-white shadow-lg">
                            T
                        </div>
                        <span class="text-lg font-bold text-purple-700">Time Cafe</span>
                    </Link>
                    <div class="space-y-1 text-center">
                        <h1 class="text-xl font-semibold text-purple-900">{{ title }}</h1>
                        <p class="text-sm text-purple-500">{{ description }}</p>
                    </div>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100">
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
