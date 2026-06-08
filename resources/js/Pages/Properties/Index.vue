<script setup>
import Pagination from '@/Components/Pagination.vue';
import UiModal from '@/Components/UiModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatMoney, statusColor, statusLabel } from '@/utils/format';
import { Head } from '@inertiajs/vue3';
import { Building2, Pencil, Plus, Search } from 'lucide-vue-next';
import { onMounted, reactive, ref, watch } from 'vue';

const { get, post, put, handle } = useApi();

const properties = ref({ data: [], links: [], meta: {} });
const loading = ref(true);
const showModal = ref(false);
const editing = ref(null);

const filters = reactive({ search: '', floor: '', status: '', min_area: '', page: 1 });
const form = reactive({
    name: '', number: '', floor: 1, area: '', price_per_day: '', status: 'available', description: '', amenities: [],
});

async function load() {
    loading.value = true;
    try {
        properties.value = await get('/api/properties', filters);
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => [filters.search, filters.floor, filters.status, filters.min_area], () => { filters.page = 1; load(); });

function openCreate() {
    editing.value = null;
    Object.assign(form, { name: '', number: '', floor: 1, area: '', price_per_day: '', status: 'available', description: '', amenities: [] });
    showModal.value = true;
}

function openEdit(p) {
    editing.value = p;
    Object.assign(form, { ...p, amenities: p.amenities || [] });
    showModal.value = true;
}

async function save() {
    const payload = { ...form, area: parseFloat(form.area), price_per_day: parseFloat(form.price_per_day), floor: parseInt(form.floor) };
    if (editing.value) {
        await handle(() => put(`/api/properties/${editing.value.id}`, payload), 'Помещение обновлено');
    } else {
        await handle(() => post('/api/properties', payload), 'Помещение создано');
    }
    showModal.value = false;
    load();
}
</script>

<template>
    <Head title="Помещения" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Помещения</h1>
                <p class="text-slate-400">Управление офисами и залами</p>
            </div>
            <button class="btn-primary" @click="openCreate"><Plus class="h-4 w-4" /> Добавить</button>
        </div>

        <div class="card mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
                    <input v-model="filters.search" placeholder="Поиск..." class="input-field pl-10" />
                </div>
                <select v-model="filters.floor" class="input-field w-auto">
                    <option value="">Все этажи</option>
                    <option v-for="f in [1,2,3,4]" :key="f" :value="f">Этаж {{ f }}</option>
                </select>
                <select v-model="filters.status" class="input-field w-auto">
                    <option value="">Все статусы</option>
                    <option value="available">Свободно</option>
                    <option value="occupied">Занято</option>
                    <option value="maintenance">Ремонт</option>
                    <option value="reserved">Резерв</option>
                </select>
                <input v-model="filters.min_area" type="number" placeholder="Мин. площадь" class="input-field w-32" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <div v-if="loading" class="col-span-full text-center py-12 text-slate-500">Загрузка...</div>
            <div
                v-for="p in properties.data"
                :key="p.id"
                class="card group transition hover:border-mayak-cyan/30 hover:shadow-lg hover:shadow-mayak-cyan/5"
            >
                <div class="mb-4 flex h-32 items-center justify-center rounded-lg bg-gradient-to-br from-slate-800 to-slate-900">
                    <Building2 class="h-12 w-12 text-mayak-cyan/30 group-hover:text-mayak-cyan/50 transition" />
                </div>
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="font-semibold text-white">{{ p.name }}</h3>
                        <p class="text-sm text-slate-400">{{ p.number }} · {{ p.area }} м² · этаж {{ p.floor }}</p>
                    </div>
                    <button class="text-slate-400 hover:text-white" @click="openEdit(p)"><Pencil class="h-4 w-4" /></button>
                </div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-lg font-bold text-mayak-cyan">{{ formatMoney(p.price_per_day) }}/сут</span>
                    <span class="chip" :class="statusColor(p.status)">{{ statusLabel(p.status, 'property') }}</span>
                </div>
                <p v-if="p.description" class="mt-2 text-xs text-slate-500 line-clamp-2">{{ p.description }}</p>
                <div v-if="p.amenities?.length" class="mt-2 flex flex-wrap gap-1">
                    <span v-for="a in p.amenities" :key="a" class="chip bg-mayak-purple/10 text-mayak-purple text-[10px]">{{ a }}</span>
                </div>
            </div>
        </div>

        <div v-if="properties.meta?.last_page > 1" class="mt-6">
            <Pagination :links="properties.links" :meta="properties.meta" @page-change="(pg) => { filters.page = pg; load(); }" />
        </div>

        <UiModal :show="showModal" :title="editing ? 'Редактировать помещение' : 'Новое помещение'" max-width="2xl" @close="showModal = false">
            <form class="grid gap-4 sm:grid-cols-2" @submit.prevent="save">
                <div><label class="mb-1 block text-sm text-slate-400">Название *</label><input v-model="form.name" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Номер *</label><input v-model="form.number" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Этаж *</label><input v-model="form.floor" type="number" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Площадь (м²) *</label><input v-model="form.area" type="number" step="0.1" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Цена за сутки (₽) *</label><input v-model="form.price_per_day" type="number" class="input-field" required /></div>
                <div><label class="mb-1 block text-sm text-slate-400">Статус</label>
                    <select v-model="form.status" class="input-field">
                        <option value="available">Свободно</option>
                        <option value="occupied">Занято</option>
                        <option value="maintenance">Ремонт</option>
                        <option value="reserved">Резерв</option>
                    </select>
                </div>
                <div class="sm:col-span-2"><label class="mb-1 block text-sm text-slate-400">Описание</label><textarea v-model="form.description" class="input-field" rows="3" /></div>
            </form>
            <template #footer>
                <div class="flex justify-end gap-3">
                    <button class="btn-secondary" @click="showModal = false">Отмена</button>
                    <button class="btn-primary" @click="save">{{ editing ? 'Сохранить' : 'Создать' }}</button>
                </div>
            </template>
        </UiModal>
    </AuthenticatedLayout>
</template>
