<script setup>
import Pagination from '@/Components/Pagination.vue';
import UiModal from '@/Components/UiModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatDate, formatMoney, statusColor, statusLabel } from '@/utils/format';
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, Download, Eye, Plus, Search } from 'lucide-vue-next';
import { onMounted, reactive, ref, watch } from 'vue';

const { get, post, handle } = useApi();

const contracts = ref({ data: [], links: [], meta: {} });
const tenants = ref([]);
const properties = ref([]);
const loading = ref(true);
const showCreate = ref(false);
const showView = ref(false);
const selected = ref(null);

const filters = reactive({ search: '', status: '', property_id: '', tenant_id: '', page: 1 });
const form = reactive({
    tenant_id: '', property_id: '', start_date: '', end_date: '',
    amount: '', extra_services: 0, extra_services_description: '', status: 'active', notes: '',
});

async function load() {
    loading.value = true;
    try {
        const [c, t, p] = await Promise.all([
            get('/api/contracts', filters),
            get('/api/tenants', { per_page: 100 }),
            get('/api/properties', { per_page: 100 }),
        ]);
        contracts.value = c;
        tenants.value = t.data;
        properties.value = p.data;
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => [filters.search, filters.status, filters.property_id, filters.tenant_id], () => { filters.page = 1; load(); });

async function save() {
    await handle(() => post('/api/contracts', {
        ...form,
        amount: parseFloat(form.amount),
        extra_services: parseFloat(form.extra_services) || 0,
    }), 'Договор создан');
    showCreate.value = false;
    load();
}

async function viewContract(c) {
    selected.value = await get(`/api/contracts/${c.id}`);
    showView.value = true;
}

function downloadPdf() {
    window.open(`/api/contracts/${selected.value.id}/pdf`, '_blank');
}

function bookProperty() {
    const params = new URLSearchParams({
        property_id: selected.value.property_id,
        tenant_id: selected.value.tenant_id,
        contract_id: selected.value.id,
    });
    window.location.href = route('bookings.index') + '?' + params.toString();
}
</script>

<template>
    <Head title="Договоры" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Договоры аренды</h1>
                <p class="text-slate-400">Управление договорами</p>
            </div>
            <button class="btn-primary" @click="showCreate = true"><Plus class="h-4 w-4" /> Новый договор</button>
        </div>

        <div class="card mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
                    <input v-model="filters.search" placeholder="Номер договора..." class="input-field pl-10" />
                </div>
                <select v-model="filters.status" class="input-field w-auto">
                    <option value="">Все статусы</option>
                    <option value="draft">Черновик</option>
                    <option value="active">Активен</option>
                    <option value="expired">Истёк</option>
                    <option value="terminated">Расторгнут</option>
                </select>
                <select v-model="filters.tenant_id" class="input-field w-auto">
                    <option value="">Все арендаторы</option>
                    <option v-for="t in tenants" :key="t.id" :value="t.id">{{ t.name }}</option>
                </select>
                <select v-model="filters.property_id" class="input-field w-auto">
                    <option value="">Все помещения</option>
                    <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.number }}</option>
                </select>
            </div>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-900/50">
                        <tr>
                            <th class="table-th">Номер</th>
                            <th class="table-th">Арендатор</th>
                            <th class="table-th">Помещение</th>
                            <th class="table-th">Период</th>
                            <th class="table-th">Сумма</th>
                            <th class="table-th">Статус</th>
                            <th class="table-th">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <tr v-if="loading"><td colspan="7" class="table-td text-center py-8">Загрузка...</td></tr>
                        <tr v-for="c in contracts.data" :key="c.id" class="hover:bg-slate-700/20">
                            <td class="table-td font-medium text-mayak-cyan">{{ c.number }}</td>
                            <td class="table-td">{{ c.tenant?.name }}</td>
                            <td class="table-td">{{ c.property?.number }}</td>
                            <td class="table-td text-sm">{{ formatDate(c.start_date) }} — {{ formatDate(c.end_date) }}</td>
                            <td class="table-td">{{ formatMoney(c.amount) }}</td>
                            <td class="table-td"><span class="chip" :class="statusColor(c.status)">{{ statusLabel(c.status, 'contract') }}</span></td>
                            <td class="table-td">
                                <button class="text-mayak-cyan hover:text-mayak-light" @click="viewContract(c)"><Eye class="h-4 w-4" /></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="contracts.links" :meta="contracts.meta" @page-change="(p) => { filters.page = p; load(); }" />
        </div>

        <!-- Create Modal -->
        <UiModal :show="showCreate" title="Новый договор" max-width="3xl" @close="showCreate = false">
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="save">
                <div><label class="mb-1 block text-sm text-slate-400">Арендатор *</label>
                    <select v-model="form.tenant_id" class="input-field" required>
                        <option value="">Выберите...</option>
                        <option v-for="t in tenants" :key="t.id" :value="t.id">{{ t.name }}</option>
                    </select>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Помещение *</label>
                    <select v-model="form.property_id" class="input-field" required>
                        <option value="">Выберите...</option>
                        <option v-for="p in properties" :key="p.id" :value="p.id">{{ p.name }} ({{ p.number }})</option>
                    </select>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Начало *</label><input v-model="form.start_date" type="date" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Окончание *</label><input v-model="form.end_date" type="date" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Сумма (₽) *</label><input v-model="form.amount" type="number" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Доп. услуги (₽)</label><input v-model="form.extra_services" type="number" class="input-field" /></div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm text-slate-400">Описание доп. услуг</label><input v-model="form.extra_services_description" class="input-field" /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Статус</label>
                    <select v-model="form.status" class="input-field"><option value="draft">Черновик</option><option value="active">Активен</option></select>
                </div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm text-slate-400">Заметки</label><textarea v-model="form.notes" class="input-field" rows="2" /></div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-3">
                    <button class="btn-secondary" @click="showCreate = false">Отмена</button>
                    <button class="btn-primary" @click="save">Создать договор</button>
                </div>
            </template>
        </UiModal>

        <!-- View Modal -->
        <UiModal :show="showView" :title="`Договор ${selected?.number}`" max-width="3xl" @close="showView = false">
            <div v-if="selected" class="space-y-4 text-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg bg-slate-900/50 p-4">
                        <p class="text-slate-400">Арендатор</p>
                        <p class="text-white font-medium">{{ selected.tenant?.name }}</p>
                        <p class="text-slate-500">{{ selected.tenant?.company }}</p>
                    </div>
                    <div class="rounded-lg bg-slate-900/50 p-4">
                        <p class="text-slate-400">Помещение</p>
                        <p class="text-white font-medium">{{ selected.property?.name }}</p>
                        <p class="text-slate-500">{{ selected.property?.area }} м², этаж {{ selected.property?.floor }}</p>
                    </div>
                </div>
                <div class="rounded-lg border border-mayak-cyan/20 bg-mayak-cyan/5 p-4">
                    <p class="text-slate-400">Период: {{ formatDate(selected.start_date) }} — {{ formatDate(selected.end_date) }}</p>
                    <p class="mt-2 text-2xl font-bold text-mayak-cyan">{{ formatMoney(parseFloat(selected.amount) + parseFloat(selected.extra_services || 0)) }}</p>
                    <p v-if="selected.extra_services_description" class="mt-1 text-slate-400">{{ selected.extra_services_description }}</p>
                </div>
                <div v-if="selected.payments?.length">
                    <p class="mb-2 font-medium text-white">Платежи</p>
                    <div v-for="p in selected.payments" :key="p.id" class="flex justify-between py-1 text-slate-400">
                        <span>{{ formatDate(p.paid_at) }}</span>
                        <span class="text-mayak-light">{{ formatMoney(p.amount) }}</span>
                    </div>
                </div>
            </div>
            <template #footer>
                <div class="flex flex-wrap justify-between gap-3">
                    <button class="btn-purple" @click="bookProperty"><Calendar class="h-4 w-4" /> Забронировать помещение</button>
                    <div class="flex gap-3">
                        <button class="btn-secondary" @click="downloadPdf"><Download class="h-4 w-4" /> Скачать PDF</button>
                        <button class="btn-secondary" @click="showView = false">Закрыть</button>
                    </div>
                </div>
            </template>
        </UiModal>
    </AuthenticatedLayout>
</template>
