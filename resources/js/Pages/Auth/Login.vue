<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Вход" />

        <h2 class="mb-6 text-center text-xl font-semibold text-white">Вход в систему</h2>

        <div v-if="status" class="mb-4 text-sm text-mayak-cyan">{{ status }}</div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="mb-1 block text-sm text-slate-400">Email</label>
                <input v-model="form.email" type="email" class="input-field" required autofocus />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-400">{{ form.errors.email }}</p>
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-400">Пароль</label>
                <input v-model="form.password" type="password" class="input-field" required />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-400">{{ form.errors.password }}</p>
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-400">
                <input v-model="form.remember" type="checkbox" class="rounded border-slate-600 bg-slate-900 text-mayak-cyan" />
                Запомнить меня
            </label>
            <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                Войти
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-400">
            Нет аккаунта?
            <Link :href="route('register')" class="text-mayak-cyan hover:text-mayak-light">Зарегистрироваться</Link>
        </p>
    </GuestLayout>
</template>
