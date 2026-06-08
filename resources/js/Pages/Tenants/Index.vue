<script setup>
import Pagination from '@/Components/Pagination.vue';
import UiModal from '@/Components/UiModal.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useApi } from '@/composables/useApi';
import { formatDate, statusColor, statusLabel } from '@/utils/format';
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { onMounted, reactive, ref, watch } from 'vue';

const { get, post, put, del, handle } = useApi();

const tenants = ref({ data: [], links: [], meta: {} });
const loading = ref(true);
const showModal = ref(false);
const editing = ref(null);

const filters = reactive({ search: '', status: '', type: '', page: 1 });
const form = reactive({
    name: '', company: '', email: '', phone: '', inn: '', type: 'company', status: 'active', notes: '',
});

async function load() {
    loading.value = true;
    try {
        tenants.value = await get('/api/tenants', filters);
    } finally {
        loading.value = false;
    }
}

onMounted(load);
watch(() => [filters.search, filters.status, filters.type], () => { filters.page = 1; load(); });

function openCreate() {
    editing.value = null;
    Object.assign(form, { name: '', company: '', email: '', phone: '', inn: '', type: 'company', status: 'active', notes: '' });
    showModal.value = true;
}

function openEdit(tenant) {
    editing.value = tenant;
    Object.assign(form, { ...tenant });
    showModal.value = true;
}

async function save() {
    if (editing.value) {
        await handle(() => put(`/api/tenants/${editing.value.id}`, form), 'Арендатор обновлён');
    } else {
        await handle(() => post('/api/tenants', form), 'Арендатор создан');
    }
    showModal.value = false;
    load();
}

async function remove(tenant) {
    if (!confirm(`Удалить арендатора ${tenant.name}?`)) return;
    await handle(() => del(`/api/tenants/${tenant.id}`), 'Арендатор удалён');
    load();
}
</script>

<template>
    <Head title="Арендаторы" />

    <AuthenticatedLayout>
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-white">Арендаторы</h1>
                <p class="text-slate-400">Управление арендаторами бизнес-центра</p>
            </div>
            <button class="btn-primary" @click="openCreate"><Plus class="h-4 w-4" /> Добавить</button>
        </div>

        <div class="card mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" />
                    <input v-model="filters.search" placeholder="Поиск..." class="input-field pl-10" />
                </div>
                <select v-model="filters.status" class="input-field w-auto">
                    <option value="">Все статусы</option>
                    <option value="active">Активен</option>
                    <option value="inactive">Неактивен</option>
                    <option value="blocked">Заблокирован</option>
                </select>
                <select v-model="filters.type" class="input-field w-auto">
                    <option value="">Все типы</option>
                    <option value="company">Компания</option>
                    <option value="individual">Физ. лицо</option>
                </select>
            </div>
        </div>

        <div class="card overflow-hidden p-0">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-900/50">
                        <tr>
                            <th class="table-th">Имя / Компания</th>
                            <th class="table-th">Email</th>
                            <th class="table-th">Телефон</th>
                            <th class="table-th">Статус</th>
                            <th class="table-th">Договоры</th>
                            <th class="table-th">Действия</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/50">
                        <tr v-if="loading"><td colspan="6" class="table-td text-center py-8 text-slate-500">Загрузка...</td></tr>
                        <tr v-else-if="!tenants.data.length"><td colspan="6" class="table-td text-center py-8 text-slate-500">Нет данных</td></tr>
                        <tr v-for="t in tenants.data" :key="t.id" class="hover:bg-slate-700/20">
                            <td class="table-td">
                                <p class="font-medium text-white">{{ t.name }}</p>
                                <p class="text-xs text-slate-500">{{ t.company }}</p>
                            </td>
                            <td class="table-td">{{ t.email }}</td>
                            <td class="table-td">{{ t.phone || '—' }}</td>
                            <td class="table-td">
                                <span class="chip" :class="statusColor(t.status)">{{ statusLabel(t.status, 'tenant') }}</span>
                            </td>
                            <td class="table-td">{{ t.contracts_count }}</td>
                            <td class="table-td">
                                <div class="flex gap-2">
                                    <Link :href="route('tenants.show', t.id)" class="text-mayak-cyan hover:text-mayak-light"><Eye class="h-4 w-4" /></Link>
                                    <button class="text-slate-400 hover:text-white" @click="openEdit(t)"><Pencil class="h-4 w-4" /></button>
                                    <button class="text-red-400 hover:text-red-300" @click="remove(t)"><Trash2 class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <Pagination :links="tenants.links" :meta="tenants.meta" @page-change="(p) => { filters.page = p; load(); }" />
        </div>

        <UiModal :show="showModal" :title="editing ? 'Редактировать арендатора' : 'Новый арендатор'" @close="showModal = false">
            <form class="space-y-4" @submit.prevent="save">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="mb-1 block text-sm text-slate-400">Имя *</label><input v-model="form.name" class="input-field" required /></div>
                    <div><label class="mb-1 block text-sm text-slate-400">Компания</label><input v-model="form.company" class="input-field" /></div>
                    <div><label class="mb-1 block text-sm text-slate-400">Email *</label><input v-model="form.email" type="email" class="input-field" required /></div>
                    <div><label class="mb-1 block text-sm text-slate-400">Телефон</label><input v-model="form.phone" class="input-field" /></div>
                    <div><label class="mb-1 block text-sm text-slate-400">ИНН</label><input v-model="form.inn" class="input-field" /></div>
                    <div><label class="mb-1 block text-sm text-slate-400">Тип</label>
                        <select v-model="form.type" class="input-field"><option value="company">Компания</option><option value="individual">Физ. лицо</option></select>
                    </div>
                    <div><label class="mb-1 block text-sm text-slate-400">Статус</label>
                        <select v-model="form.status" class="input-field"><option value="active">Активен</option><option value="inactive">Неактивен</option><option value="blocked">Заблокирован</option></select>
                    </div>
                </div>
                <div><label class="mb-1 block text-sm text-slate-400">Заметки</label><textarea v-model="form.notes" class="input-field" rows="2" /></div>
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
