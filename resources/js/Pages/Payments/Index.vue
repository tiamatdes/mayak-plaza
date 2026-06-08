<script setup>
import Pagination from '@/Components/Pagination.vue';
import UiModal from '@/Components/UiModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatDate, formatMoney, statusColor, statusLabel } from '@/utils/format';
import { Head } from '@inertiajs/vue3';
import { BarElement, CategoryScale, Chart as ChartJS, Legend, LinearScale, Title, Tooltip } from 'chart.js';
import { CreditCard, Plus, TrendingUp } from 'lucide-vue-next';
import { onMounted, reactive, ref, watch } from 'vue';
import { Bar } from 'vue-chartjs';

ChartJS.register(CategoryScale, LinearScale, BarElement, Title, Tooltip, Legend);

const { get, post, handle } = useApi();

const payments = ref({ data: [], links: [], meta: {} });
const reports = ref(null);
const contracts = ref([]);
const loading = ref(true);
const showModal = ref(false);

const filters = reactive({ status: '', method: '', contract_id: '', page: 1 });
const form = reactive({
    contract_id: '', amount: '', method: 'bank_transfer', paid_at: new Date().toISOString().slice(0, 10), status: 'completed', reference: '', notes: '',
});

const methodLabels = { cash: 'Наличные', card: 'Карта', bank_transfer: 'Безнал', online: 'Онлайн' };

async function load() {
    loading.value = true;
    try {
        const [p, r, c] = await Promise.all([
            get('/api/payments', filters),
            get('/api/payments/reports/summary'),
            get('/api/contracts', { status: 'active', per_page: 100 }),
        ]);
        payments.value = p;
        reports.value = r;
        contracts.value = c.data;
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => [filters.status, filters.method, filters.contract_id], () => { filters.page = 1; load(); });

async function save() {
    await handle(() => post('/api/payments', { ...form, amount: parseFloat(form.amount) }), 'Платёж зарегистрирован');
    showModal.value = false;
    load();
}

const reportChart = () => ({
    labels: reports.value?.last_6_months?.map((m) => m.label) || [],
    datasets: [{
        label: 'Доход (₽)',
        data: reports.value?.last_6_months?.map((m) => m.total) || [],
        backgroundColor: '#7B3FE4',
    }],
});
</script>

<template>
    <Head title="Платежи" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Платежи</h1>
                <p class="text-slate-400">История и отчёты по доходам</p>
            </div>
            <button class="btn-primary" @click="showModal = true"><Plus class="h-4 w-4" /> Оплатить договор</button>
        </div>

        <div v-if="reports" class="mb-6 grid gap-4 sm:grid-cols-2">
            <div class="card flex items-center gap-4">
                <div class="rounded-lg bg-mayak-cyan/10 p-3"><TrendingUp class="h-6 w-6 text-mayak-cyan" /></div>
                <div>
                    <p class="text-sm text-slate-400">Доход за месяц</p>
                    <p class="text-2xl font-bold text-white">{{ formatMoney(reports.monthly_income) }}</p>
                </div>
            </div>
            <div class="card">
                <h3 class="mb-2 text-sm text-slate-400">Доходы за 6 месяцев</h3>
                <div class="h-32">
                    <Bar :data="reportChart()" :options="{ responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { color: '#94a3b8' }, grid: { display: false } }, y: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } } } }" />
                </div>
            </div>
        </div>

        <div class="card mb-6">
            <div class="flex flex-wrap gap-4">
                <select v-model="filters.status" class="input-field w-auto">
                    <option value="">Все статусы</option>
                    <option value="completed">Оплачен</option>
                    <option value="pending">Ожидает</option>
                </select>
                <select v-model="filters.method" class="input-field w-auto">
                    <option value="">Все способы</option>
                    <option v-for="(label, key) in methodLabels" :key="key" :value="key">{{ label }}</option>
                </select>
                <select v-model="filters.contract_id" class="input-field w-auto">
                    <option value="">Все договоры</option>
                    <option v-for="c in contracts" :key="c.id" :value="c.id">{{ c.number }}</option>
                </select>
            </div>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-900/50">
                        <tr>
                            <th class="table-th">Дата</th>
                            <th class="table-th">Договор</th>
                            <th class="table-th">Арендатор</th>
                            <th class="table-th">Сумма</th>
                            <th class="table-th">Способ</th>
                            <th class="table-th">Статус</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <tr v-if="loading"><td colspan="6" class="table-td text-center py-8">Загрузка...</td></tr>
                        <tr v-for="p in payments.data" :key="p.id" class="hover:bg-slate-700/20">
                            <td class="table-td">{{ formatDate(p.paid_at) }}</td>
                            <td class="table-td text-mayak-cyan">{{ p.contract?.number }}</td>
                            <td class="table-td">{{ p.tenant?.name }}</td>
                            <td class="table-td font-medium">{{ formatMoney(p.amount) }}</td>
                            <td class="table-td">{{ methodLabels[p.method] }}</td>
                            <td class="table-td"><span class="chip" :class="statusColor(p.status)">{{ statusLabel(p.status, 'payment') }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="payments.links" :meta="payments.meta" @page-change="(p) => { filters.page = p; load(); }" />
        </div>

        <UiModal :show="showModal" title="Оплатить договор" @close="showModal = false">
            <form class="space-y-4" @submit.prevent="save">
                <div><label class="mb-1 block text-sm text-slate-400">Договор *</label>
                    <select v-model="form.contract_id" class="input-field" required>
                        <option value="">Выберите...</option>
                        <option v-for="c in contracts" :key="c.id" :value="c.id">{{ c.number }} — {{ c.tenant?.name }}</option>
                    </select>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Сумма (₽) *</label><input v-model="form.amount" type="number" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Способ оплаты</label>
                    <select v-model="form.method" class="input-field">
                        <option v-for="(label, key) in methodLabels" :key="key" :value="key">{{ label }}</option>
                    </select>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Дата оплаты *</label><input v-model="form.paid_at" type="date" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Референс</label><input v-model="form.reference" class="input-field" /></div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-3">
                    <button class="btn-secondary" @click="showModal = false">Отмена</button>
                    <button class="btn-primary" @click="save"><CreditCard class="h-4 w-4" /> Оплатить</button>
                </div>
            </template>
        </UiModal>
    </AuthenticatedLayout>
</template>
