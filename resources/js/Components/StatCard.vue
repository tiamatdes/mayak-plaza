<script setup>
defineProps({
    title: String,
    value: [String, Number],
    icon: Object,
    color: { type: String, default: 'cyan' },
});

const colors = {
    cyan: 'from-mayak-cyan/20 to-mayak-cyan/5 border-mayak-cyan/30 text-mayak-cyan',
    purple: 'from-mayak-purple/20 to-mayak-purple/5 border-mayak-purple/30 text-mayak-purple',
    indigo: 'from-mayak-indigo/20 to-mayak-indigo/5 border-mayak-indigo/30 text-mayak-indigo',
    light: 'from-mayak-light/20 to-mayak-light/5 border-mayak-light/30 text-mayak-light',
};
</script>

<template>
    <div
        class="card border bg-gradient-to-br transition hover:scale-[1.02]"
        :class="colors[color]"
    >
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-slate-400">{{ title }}</p>
                <p class="mt-2 text-3xl font-bold text-white">{{ value }}</p>
            </div>
            <div class="rounded-lg bg-slate-900/50 p-3">
                <component :is="icon" class="h-6 w-6" />
            </div>
        </div>
    </div>
</template>
