<script setup>
import StatCard from '@/Components/StatCard.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatMoney } from '@/utils/format';
import { Head, Link } from '@inertiajs/vue3';
import {
    ArcElement, BarElement, CategoryScale, Chart as ChartJS, Legend, LineElement, LinearScale, PointElement, Title, Tooltip,
} from 'chart.js';
import {
    Building2, Calendar, CreditCard, FileText, Plus, TrendingUp, Users,
} from 'lucide-vue-next';
import { onMounted, ref } from 'vue';
import { Bar, Doughnut, Line } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, PointElement, LineElement, BarElement, ArcElement, Title, Tooltip, Legend);

const { get } = useApi();
const data = ref(null);
const loading = ref(true);

onMounted(async () => {
    try {
        data.value = await get('/api/dashboard');
    } finally {
        loading.value = false;
    }
});

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: { legend: { labels: { color: '#94a3b8' } } },
    scales: {
        x: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } },
        y: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } },
    },
};

const incomeChartData = () => ({
    labels: data.value?.income_chart?.map((i) => i.month) || [],
    datasets: [{
        label: 'Доход (₽)',
        data: data.value?.income_chart?.map((i) => i.income) || [],
        borderColor: '#00B4D8',
        backgroundColor: 'rgba(0, 180, 216, 0.1)',
        fill: true,
        tension: 0.4,
    }],
});

const occupancyChartData = () => ({
    labels: data.value?.occupancy_chart?.map((i) => i.month) || [],
    datasets: [{
        label: 'Занято',
        data: data.value?.occupancy_chart?.map((i) => i.occupied) || [],
        backgroundColor: '#7B3FE4',
    }],
});

const topPropertiesChart = () => ({
    labels: data.value?.top_properties?.map((p) => p.number) || [],
    datasets: [{
        data: data.value?.top_properties?.map((p) => p.contracts_count) || [],
        backgroundColor: ['#00B4D8', '#7B3FE4', '#4F46E5', '#22D3EE', '#E0F2FE'],
    }],
});
</script>

<template>
    <Head title="Дашборд" />

    <AuthenticatedLayout>
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white">Дашборд</h1>
            <p class="text-slate-400">Обзор бизнес-центра «Маяк-Плаза»</p>
        </div>

        <div v-if="loading" class="text-center text-slate-400 py-20">Загрузка...</div>

        <template v-else-if="data">
            <div class="mb-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard title="Активных договоров" :value="data.stats.active_contracts" :icon="FileText" color="cyan" />
                <StatCard title="Свободных помещений" :value="data.stats.available_properties" :icon="Building2" color="purple" />
                <StatCard title="Доход за месяц" :value="formatMoney(data.stats.monthly_income)" :icon="TrendingUp" color="light" />
                <StatCard title="Средний чек" :value="formatMoney(data.stats.avg_payment)" :icon="CreditCard" color="indigo" />
            </div>

            <div class="mb-8 flex flex-wrap gap-3">
                <Link :href="route('tenants.index')" class="btn-primary"><Users class="h-4 w-4" /> Арендаторы</Link>
                <Link :href="route('contracts.index')" class="btn-purple"><FileText class="h-4 w-4" /> Новый договор</Link>
                <Link :href="route('bookings.index')" class="btn-secondary"><Calendar class="h-4 w-4" /> Бронирование</Link>
                <Link :href="route('payments.index')" class="btn-secondary"><Plus class="h-4 w-4" /> Оплата</Link>
            </div>

            <div class="mb-8 grid gap-6 lg:grid-cols-2">
                <div class="card">
                    <h3 class="mb-4 font-semibold text-white">Доходы за 6 месяцев</h3>
                    <div class="h-64">
                        <Line :data="incomeChartData()" :options="chartOptions" />
                    </div>
                </div>
                <div class="card">
                    <h3 class="mb-4 font-semibold text-white">Заполняемость</h3>
                    <div class="h-64">
                        <Bar :data="occupancyChartData()" :options="chartOptions" />
                    </div>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="card lg:col-span-1">
                    <h3 class="mb-4 font-semibold text-white">Топ помещений</h3>
                    <div class="h-48">
                        <Doughnut
                            :data="topPropertiesChart()"
                            :options="{ responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8' } } } }"
                        />
                    </div>
                </div>
                <div class="card lg:col-span-2">
                    <h3 class="mb-4 font-semibold text-white">Предстоящие бронирования</h3>
                    <div v-if="data.upcoming_bookings.length" class="space-y-3">
                        <div
                            v-for="b in data.upcoming_bookings"
                            :key="b.id"
                            class="flex items-center justify-between rounded-lg bg-slate-900/50 px-4 py-3"
                        >
                            <div>
                                <p class="font-medium text-white">{{ b.property?.name }}</p>
                                <p class="text-sm text-slate-400">{{ b.tenant?.name }}</p>
                            </div>
                            <div class="text-right text-sm">
                                <p class="text-mayak-cyan">{{ new Date(b.date).toLocaleDateString('ru-RU') }}</p>
                                <p class="text-slate-500">{{ b.start_time?.slice(0,5) }} — {{ b.end_time?.slice(0,5) }}</p>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-slate-500">Нет предстоящих бронирований</p>
                </div>
            </div>
        </template>
    </AuthenticatedLayout>
</template>
