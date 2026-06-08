<script setup>
import Pagination from '@/Components/Pagination.vue';
import UiModal from '@/Components/UiModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatDate, statusColor, statusLabel } from '@/utils/format';
import { Head } from '@inertiajs/vue3';
import { Calendar, ChevronLeft, ChevronRight, Plus } from 'lucide-vue-next';
import { computed, onMounted, reactive, ref, watch } from 'vue';

const { get, post, handle } = useApi();

const bookings = ref({ data: [], links: [], meta: {} });
const upcoming = ref([]);
const tenants = ref([]);
const properties = ref([]);
const loading = ref(true);
const showModal = ref(false);
const viewMode = ref('month');
const currentDate = ref(new Date());

const filters = reactive({ status: '', property_id: '', page: 1 });
const form = reactive({
    tenant_id: '', property_id: '', contract_id: '', date: '', start_time: '10:00', end_time: '12:00', status: 'pending', purpose: '', notes: '',
});

const monthLabel = computed(() => currentDate.value.toLocaleDateString('ru-RU', { month: 'long', year: 'numeric' }));

const calendarDays = computed(() => {
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const startPad = (firstDay.getDay() + 6) % 7;
    const days = [];

    for (let i = 0; i < startPad; i++) days.push(null);
    for (let d = 1; d <= lastDay.getDate(); d++) {
        const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
        const dayBookings = bookings.value.data?.filter((b) => b.date?.slice(0, 10) === dateStr) || [];
        days.push({ day: d, date: dateStr, bookings: dayBookings });
    }
    return days;
});

async function load() {
    loading.value = true;
    const year = currentDate.value.getFullYear();
    const month = currentDate.value.getMonth();
    const from = `${year}-${String(month + 1).padStart(2, '0')}-01`;
    const to = `${year}-${String(month + 1).padStart(2, '0')}-${new Date(year, month + 1, 0).getDate()}`;

    try {
        const [b, u, t, p] = await Promise.all([
            get('/api/bookings', { ...filters, from, to, per_page: 50 }),
            get('/api/bookings', { upcoming: 1, per_page: 10 }),
            get('/api/tenants', { per_page: 100 }),
            get('/api/properties', { per_page: 100 }),
        ]);
        bookings.value = b;
        upcoming.value = u.data;
        tenants.value = t.data;
        properties.value = p.data;
    } finally {
        loading.value = false;
    }
}

onMounted(() => {
    const params = new URLSearchParams(window.location.search);
    if (params.get('property_id')) form.property_id = params.get('property_id');
    if (params.get('tenant_id')) form.tenant_id = params.get('tenant_id');
    if (params.get('contract_id')) form.contract_id = params.get('contract_id');
    if (params.get('property_id')) showModal.value = true;
    load();
});

watch(currentDate, load);

function prevMonth() {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() - 1, 1);
}

function nextMonth() {
    currentDate.value = new Date(currentDate.value.getFullYear(), currentDate.value.getMonth() + 1, 1);
}

async function save() {
    await handle(() => post('/api/bookings', form), 'Бронирование создано');
    showModal.value = false;
    load();
}
</script>

<template>
    <Head title="Бронирования" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Бронирования</h1>
                <p class="text-slate-400">Календарь и управление бронями</p>
            </div>
            <button class="btn-primary" @click="showModal = true"><Plus class="h-4 w-4" /> Забронировать</button>
        </div>

        <div class="mb-6 grid gap-6 lg:grid-cols-3">
            <div class="card lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <button class="btn-secondary !p-2" @click="prevMonth"><ChevronLeft class="h-4 w-4" /></button>
                    <h2 class="flex items-center gap-2 font-semibold text-white capitalize">
                        <Calendar class="h-5 w-5 text-mayak-cyan" /> {{ monthLabel }}
                    </h2>
                    <button class="btn-secondary !p-2" @click="nextMonth"><ChevronRight class="h-4 w-4" /></button>
                </div>
                <div class="grid grid-cols-7 gap-1 text-center text-xs text-slate-500 mb-2">
                    <div v-for="d in ['Пн','Вт','Ср','Чт','Пт','Сб','Вс']" :key="d">{{ d }}</div>
                </div>
                <div class="grid grid-cols-7 gap-1">
                    <div v-for="(day, i) in calendarDays" :key="i" class="min-h-[80px] rounded-lg border border-slate-700/30 p-1"
                        :class="day ? 'bg-slate-900/30' : ''">
                        <template v-if="day">
                            <span class="text-xs text-slate-400">{{ day.day }}</span>
                            <div v-for="b in day.bookings.slice(0, 2)" :key="b.id"
                                class="mt-1 truncate rounded px-1 text-[10px]"
                                :class="statusColor(b.status)">
                                {{ b.start_time?.slice(0,5) }} {{ b.property?.number }}
                            </div>
                            <span v-if="day.bookings.length > 2" class="text-[10px] text-slate-500">+{{ day.bookings.length - 2 }}</span>
                        </template>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="mb-4 font-semibold text-white">Предстоящие</h3>
                <div v-if="upcoming.length" class="space-y-3">
                    <div v-for="b in upcoming" :key="b.id" class="rounded-lg bg-slate-900/50 p-3 text-sm">
                        <p class="font-medium text-white">{{ b.property?.name }}</p>
                        <p class="text-slate-400">{{ b.tenant?.name }}</p>
                        <p class="mt-1 text-mayak-cyan">{{ formatDate(b.date) }} {{ b.start_time?.slice(0,5) }}–{{ b.end_time?.slice(0,5) }}</p>
                        <span class="chip mt-1" :class="statusColor(b.status)">{{ statusLabel(b.status, 'booking') }}</span>
                    </div>
                </div>
                <p v-else class="text-slate-500">Нет предстоящих бронирований</p>
            </div>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-900/50">
                        <tr>
                            <th class="table-th">Дата</th>
                            <th class="table-th">Время</th>
                            <th class="table-th">Помещение</th>
                            <th class="table-th">Арендатор</th>
                            <th class="table-th">Цель</th>
                            <th class="table-th">Статус</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <tr v-for="b in bookings.data" :key="b.id" class="hover:bg-slate-700/20">
                            <td class="table-td">{{ formatDate(b.date) }}</td>
                            <td class="table-td">{{ b.start_time?.slice(0,5) }} — {{ b.end_time?.slice(0,5) }}</td>
                            <td class="table-td">{{ b.property?.number }}</td>
                            <td class="table-td">{{ b.tenant?.name }}</td>
                            <td class="table-td">{{ b.purpose || '—' }}</td>
                            <td class="table-td"><span class="chip" :class="statusColor(b.status)">{{ statusLabel(b.status, 'booking') }}</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="bookings.links" :meta="bookings.meta" @page-change="(p) => { filters.page = p; load(); }" />
        </div>

        <UiModal :show="showModal" title="Забронировать помещение" max-width="2xl" @close="showModal = false">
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
                <div><label class="mb-1 block text-sm text-slate-400">Дата *</label><input v-model="form.date" type="date" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Статус</label>
                    <select v-model="form.status" class="input-field"><option value="pending">Ожидает</option><option value="confirmed">Подтверждено</option></select>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Начало *</label><input v-model="form.start_time" type="time" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Окончание *</label><input v-model="form.end_time" type="time" class="input-field" required /></div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm text-slate-400">Цель</label><input v-model="form.purpose" class="input-field" /></div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-3">
                    <button class="btn-secondary" @click="showModal = false">Отмена</button>
                    <button class="btn-primary" @click="save">Забронировать</button>
                </div>
            </template>
        </UiModal>
    </AuthenticatedLayout>
</template>
