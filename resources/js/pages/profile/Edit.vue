<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import { update as profileUpdate, show as profileShow } from '@/routes/profile';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

const props = defineProps<{
    profile: {
        first_name: string;
        last_name: string;
        birth_date: string | null;
        email: string;
        avatar_url: string | null;
    };
}>();

const avatarPreview = ref<string | null>(props.profile.avatar_url);

const form = useForm({
    first_name: props.profile.first_name,
    last_name: props.profile.last_name,
    birth_date: props.profile.birth_date ?? '',
    current_password: '',
    password: '',
    password_confirmation: '',
    avatar: null as File | null,
});

function onAvatarChange(e: Event) {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) {
        form.avatar = file;
        avatarPreview.value = URL.createObjectURL(file);
    }
}

function submit() {
    form.patch(profileUpdate().url, { forceFormData: true });
}
</script>

<template>
    <Head title="Редактировать профиль" />

    <div class="mx-auto max-w-xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-purple-900">Редактировать профиль</h1>
        </div>

        <form @submit.prevent="submit" class="space-y-6">
            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-5">
                <!-- Avatar -->
                <div class="flex flex-col items-center gap-4">
                    <div class="relative">
                        <img
                            v-if="avatarPreview"
                            :src="avatarPreview"
                            alt="Аватар"
                            class="h-24 w-24 rounded-2xl object-cover ring-2 ring-purple-200"
                        />
                        <div v-else class="flex h-24 w-24 items-center justify-center rounded-2xl bg-purple-100 text-4xl">
                            👤
                        </div>
                    </div>
                    <label class="cursor-pointer rounded-xl bg-purple-50 px-4 py-2 text-sm font-medium text-purple-600 hover:bg-purple-100">
                        Сменить фото
                        <input type="file" accept="image/*" class="hidden" @change="onAvatarChange" />
                    </label>
                    <InputError :message="form.errors.avatar" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="grid gap-2">
                        <Label for="first_name" class="text-purple-900">Имя</Label>
                        <Input id="first_name" v-model="form.first_name" type="text" required />
                        <InputError :message="form.errors.first_name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="last_name" class="text-purple-900">Фамилия</Label>
                        <Input id="last_name" v-model="form.last_name" type="text" required />
                        <InputError :message="form.errors.last_name" />
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="birth_date" class="text-purple-900">Дата рождения</Label>
                    <Input id="birth_date" v-model="form.birth_date" type="date" />
                    <InputError :message="form.errors.birth_date" />
                </div>
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-purple-100 space-y-5">
                <h2 class="font-semibold text-purple-900">Смена пароля</h2>
                <div class="grid gap-2">
                    <Label for="current_password" class="text-purple-900">Текущий пароль</Label>
                    <PasswordInput id="current_password" v-model="form.current_password" placeholder="Введи текущий пароль" />
                    <InputError :message="form.errors.current_password" />
                </div>
                <div class="grid gap-2">
                    <Label for="password" class="text-purple-900">Новый пароль</Label>
                    <PasswordInput id="password" v-model="form.password" placeholder="Новый пароль" />
                    <InputError :message="form.errors.password" />
                </div>
                <div class="grid gap-2">
                    <Label for="password_confirmation" class="text-purple-900">Подтверждение пароля</Label>
                    <PasswordInput id="password_confirmation" v-model="form.password_confirmation" placeholder="Повторите новый пароль" />
                    <InputError :message="form.errors.password_confirmation" />
                </div>
            </div>

            <div class="flex gap-3">
                <Button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700" :disabled="form.processing">
                    <Spinner v-if="form.processing" />
                    Сохранить
                </Button>
                <a :href="profileShow()" class="rounded-xl border border-purple-200 px-5 py-2.5 text-sm font-medium text-purple-600 hover:bg-purple-50 flex items-center">
                    Отмена
                </a>
            </div>
        </form>
    </div>
</template>
