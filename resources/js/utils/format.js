export function formatMoney(value) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        maximumFractionDigits: 0,
    }).format(value || 0);
}

export function formatDate(date) {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
}

export function statusLabel(status, type = 'default') {
    const maps = {
        tenant: { active: 'Активен', inactive: 'Неактивен', blocked: 'Заблокирован' },
        contract: { draft: 'Черновик', active: 'Активен', expired: 'Истёк', terminated: 'Расторгнут' },
        property: { available: 'Свободно', occupied: 'Занято', maintenance: 'Ремонт', reserved: 'Резерв' },
        booking: { pending: 'Ожидает', confirmed: 'Подтверждено', cancelled: 'Отменено', completed: 'Завершено' },
        payment: { pending: 'Ожидает', completed: 'Оплачен', failed: 'Ошибка', refunded: 'Возврат' },
    };

    return maps[type]?.[status] || status;
}

export function statusColor(status) {
    const colors = {
        active: 'bg-green-500/20 text-green-400',
        available: 'bg-green-500/20 text-green-400',
        confirmed: 'bg-green-500/20 text-green-400',
        completed: 'bg-green-500/20 text-green-400',
        pending: 'bg-yellow-500/20 text-yellow-400',
        draft: 'bg-slate-500/20 text-slate-400',
        inactive: 'bg-slate-500/20 text-slate-400',
        expired: 'bg-orange-500/20 text-orange-400',
        occupied: 'bg-mayak-cyan/20 text-mayak-cyan',
        reserved: 'bg-mayak-purple/20 text-mayak-purple',
        maintenance: 'bg-red-500/20 text-red-400',
        blocked: 'bg-red-500/20 text-red-400',
        cancelled: 'bg-red-500/20 text-red-400',
        terminated: 'bg-red-500/20 text-red-400',
        failed: 'bg-red-500/20 text-red-400',
        refunded: 'bg-orange-500/20 text-orange-400',
    };

    return colors[status] || 'bg-slate-500/20 text-slate-400';
}
