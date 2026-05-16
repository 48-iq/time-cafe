<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';

const loginForm = { action: store().url, method: 'post' as const };

defineOptions({
    layout: {
        title: 'Вход в аккаунт',
        description: 'Введи email и пароль для входа',
    },
});

defineProps<{
    status?: string;
    canRegister: boolean;
}>();
</script>

<template>
    <Head title="Вход" />

    <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
        {{ status }}
    </div>

    <Form
        v-bind="loginForm"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-5"
    >
        <div class="grid gap-4">
            <div class="grid gap-1.5">
                <Label for="email" class="text-purple-900">Электронная почта</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                    class="border-purple-200 focus-visible:border-purple-500 focus-visible:ring-purple-200"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-1.5">
                <Label for="password" class="text-purple-900">Пароль</Label>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Пароль"
                    class="border-purple-200 focus-visible:border-purple-500 focus-visible:ring-purple-200"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center gap-2">
                <Checkbox id="remember" name="remember" :tabindex="3" />
                <Label for="remember" class="cursor-pointer text-sm text-purple-700">Запомнить меня</Label>
            </div>

            <Button
                type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Войти
            </Button>
        </div>

        <div v-if="canRegister" class="text-center text-sm text-purple-500">
            Нет аккаунта?
            <TextLink :href="register()" :tabindex="5" class="text-purple-700 underline underline-offset-4 hover:text-purple-900">
                Зарегистрироваться
            </TextLink>
        </div>
    </Form>
</template>
