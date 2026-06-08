<script setup>
import ToastContainer from '@/Components/ToastContainer.vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Building2, Calendar, ChevronDown, CreditCard, FileText, LayoutDashboard, LogOut, Menu, Users, X,
} from 'lucide-vue-next';
import { computed, ref } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
const sidebarOpen = ref(false);
const userMenuOpen = ref(false);

const navigation = [
    { name: 'Дашборд', href: 'dashboard', icon: LayoutDashboard },
    { name: 'Арендаторы', href: 'tenants.index', icon: Users },
    { name: 'Договоры', href: 'contracts.index', icon: FileText },
    { name: 'Бронирования', href: 'bookings.index', icon: Calendar },
    { name: 'Платежи', href: 'payments.index', icon: CreditCard },
    { name: 'Помещения', href: 'properties.index', icon: Building2 },
];

function isActive(routeName) {
    return route().current(routeName) || route().current(routeName.replace('.index', '.*'));
}
</script>

<template>
    <div class="min-h-screen bg-mayak-dark">
        <ToastContainer />

        <!-- Mobile sidebar -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-40 lg:hidden">
            <div class="fixed inset-0 bg-black/60" @click="sidebarOpen = false" />
            <div class="fixed inset-y-0 left-0 w-64 bg-slate-900 border-r border-slate-700 p-4">
                <div class="flex items-center justify-between mb-8">
                    <span class="text-xl font-bold text-mayak-cyan">Маяк-Плаза</span>
                    <button @click="sidebarOpen = false"><X class="h-6 w-6" /></button>
                </div>
                <nav class="space-y-1">
                    <Link
                        v-for="item in navigation"
                        :key="item.name"
                        :href="route(item.href)"
                        class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition"
                        :class="isActive(item.href)
                            ? 'bg-mayak-cyan/10 text-mayak-cyan'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                        @click="sidebarOpen = false"
                    >
                        <component :is="item.icon" class="h-5 w-5" />
                        {{ item.name }}
                    </Link>
                </nav>
            </div>
        </div>

        <!-- Desktop sidebar -->
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 border-r border-slate-700/50 bg-slate-900/80 backdrop-blur lg:block">
            <div class="flex h-16 items-center gap-2 border-b border-slate-700/50 px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-mayak-cyan to-mayak-purple">
                    <Building2 class="h-5 w-5 text-white" />
                </div>
                <div>
                    <p class="font-bold text-white">Маяк-Плаза</p>
                    <p class="text-xs text-slate-500">Бизнес-центр</p>
                </div>
            </div>
            <nav class="space-y-1 p-4">
                <Link
                    v-for="item in navigation"
                    :key="item.name"
                    :href="route(item.href)"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition"
                    :class="isActive(item.href)
                        ? 'bg-mayak-cyan/10 text-mayak-cyan shadow-sm shadow-mayak-cyan/10'
                        : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                >
                    <component :is="item.icon" class="h-5 w-5" />
                    {{ item.name }}
                </Link>
            </nav>
        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-slate-700/50 bg-slate-900/80 px-4 backdrop-blur lg:px-8">
                <button class="lg:hidden text-slate-400" @click="sidebarOpen = true">
                    <Menu class="h-6 w-6" />
                </button>
                <div class="hidden lg:block" />
                <div class="relative">
                    <button
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-slate-800"
                        @click="userMenuOpen = !userMenuOpen"
                    >
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-mayak-purple text-sm font-bold text-white">
                            {{ user?.name?.charAt(0) }}
                        </div>
                        <span class="hidden text-slate-300 sm:block">{{ user?.name }}</span>
                        <ChevronDown class="h-4 w-4 text-slate-500" />
                    </button>
                    <div
                        v-if="userMenuOpen"
                        class="absolute right-0 mt-2 w-48 rounded-lg border border-slate-700 bg-slate-800 py-1 shadow-xl"
                    >
                        <Link
                            :href="route('profile.edit')"
                            class="block px-4 py-2 text-sm text-slate-300 hover:bg-slate-700"
                            @click="userMenuOpen = false"
                        >
                            Профиль
                        </Link>
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="flex w-full items-center gap-2 px-4 py-2 text-sm text-red-400 hover:bg-slate-700"
                        >
                            <LogOut class="h-4 w-4" /> Выйти
                        </Link>
                    </div>
                </div>
            </header>

            <main class="p-4 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
