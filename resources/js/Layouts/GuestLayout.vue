<script setup>
import { Building2 } from 'lucide-vue-next';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="flex min-h-screen flex-col items-center justify-center bg-mayak-dark px-4">
        <div class="mb-8 text-center">
            <Link :href="route('login')" class="inline-flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-mayak-cyan to-mayak-purple">
                    <Building2 class="h-7 w-7 text-white" />
                </div>
                <div class="text-left">
                    <h1 class="text-2xl font-bold text-white">Маяк-Плаза</h1>
                    <p class="text-sm text-slate-400">Система управления бизнес-центром</p>
                </div>
            </Link>
        </div>
        <div class="w-full max-w-md rounded-2xl border border-slate-700/50 bg-slate-800/50 p-8 shadow-2xl backdrop-blur">
            <slot />
        </div>
    </div>
</template>
