<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Регистрация" />

        <h2 class="mb-6 text-center text-xl font-semibold text-white">Регистрация</h2>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="mb-1 block text-sm text-slate-400">Имя</label>
                <input v-model="form.name" type="text" class="input-field" required autofocus />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-400">{{ form.errors.name }}</p>
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-400">Email</label>
                <input v-model="form.email" type="email" class="input-field" required />
                <p v-if="form.errors.email" class="mt-1 text-sm text-red-400">{{ form.errors.email }}</p>
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-400">Пароль</label>
                <input v-model="form.password" type="password" class="input-field" required />
                <p v-if="form.errors.password" class="mt-1 text-sm text-red-400">{{ form.errors.password }}</p>
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-400">Подтверждение пароля</label>
                <input v-model="form.password_confirmation" type="password" class="input-field" required />
            </div>
            <button type="submit" class="btn-primary w-full" :disabled="form.processing">
                Зарегистрироваться
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-400">
            Уже есть аккаунт?
            <Link :href="route('login')" class="text-mayak-cyan hover:text-mayak-light">Войти</Link>
        </p>
    </GuestLayout>
</template>
