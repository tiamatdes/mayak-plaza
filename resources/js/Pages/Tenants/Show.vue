<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatDate, formatMoney, statusColor, statusLabel } from '@/utils/format';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Calendar, FileText } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const props = defineProps({ tenantId: Number });
const { get } = useApi();
const tenant = ref(null);
const loading = ref(true);

onMounted(async () => {
    tenant.value = await get(`/api/tenants/${props.tenantId}`);
    loading.value = false;
});
</script>

<template>
    <Head :title="tenant?.name || 'Арендатор'" />

    <AuthenticatedLayout>
        <Link :href="route('tenants.index')" class="mb-6 inline-flex items-center gap-2 text-sm text-slate-400 hover:text-mayak-cyan">
            <ArrowLeft class="h-4 w-4" /> Назад к списку
        </Link>

        <div v-if="loading" class="text-center py-20 text-slate-500">Загрузка...</div>

        <template v-else-if="tenant">
            <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ tenant.name }}</h1>
                    <p class="text-slate-400">{{ tenant.company }}</p>
                </div>
                <span class="chip text-sm" :class="statusColor(tenant.status)">{{ statusLabel(tenant.status, 'tenant') }}</span>
            </div>

            <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card"><p class="text-sm text-slate-400">Email</p><p class="text-white">{{ tenant.email }}</p></div>
                <div class="card"><p class="text-sm text-slate-400">Телефон</p><p class="text-white">{{ tenant.phone || '—' }}</p></div>
                <div class="card"><p class="text-sm text-slate-400">ИНН</p><p class="text-white">{{ tenant.inn || '—' }}</p></div>
                <div class="card"><p class="text-sm text-slate-400">Тип</p><p class="text-white">{{ tenant.type === 'company' ? 'Компания' : 'Физ. лицо' }}</p></div>
            </div>

            <div class="card">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-white">
                    <FileText class="h-5 w-5 text-mayak-cyan" /> История договоров
                </h2>
                <div v-if="tenant.contracts?.length" class="space-y-3">
                    <div
                        v-for="c in tenant.contracts"
                        :key="c.id"
                        class="flex flex-wrap items-center justify-between gap-4 rounded-lg bg-slate-900/50 px-4 py-3"
                    >
                        <div>
                            <p class="font-medium text-white">{{ c.number }}</p>
                            <p class="text-sm text-slate-400">{{ c.property?.name }} ({{ c.property?.number }})</p>
                        </div>
                        <div class="text-sm text-slate-400">
                            {{ formatDate(c.start_date) }} — {{ formatDate(c.end_date) }}
                        </div>
                        <div class="text-mayak-cyan font-medium">{{ formatMoney(c.amount) }}</div>
                        <span class="chip" :class="statusColor(c.status)">{{ statusLabel(c.status, 'contract') }}</span>
                    </div>
                </div>
                <p v-else class="text-slate-500">Нет договоров</p>
            </div>

            <div v-if="tenant.bookings?.length" class="card mt-6">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold text-white">
                    <Calendar class="h-5 w-5 text-mayak-purple" /> Бронирования
                </h2>
                <div class="space-y-2">
                    <div v-for="b in tenant.bookings" :key="b.id" class="flex justify-between rounded-lg bg-slate-900/50 px-4 py-2 text-sm">
                        <span class="text-white">{{ b.property?.name }}</span>
                        <span class="text-slate-400">{{ formatDate(b.date) }} {{ b.start_time?.slice(0,5) }}</span>
                    </div>
                </div>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
