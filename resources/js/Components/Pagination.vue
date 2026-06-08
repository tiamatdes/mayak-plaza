<script setup>
defineProps({
    links: Array,
    meta: Object,
});

const emit = defineEmits(['page-change']);
</script>

<template>
    <div v-if="meta" class="flex items-center justify-between border-t border-slate-700 px-4 py-3">
        <p class="text-sm text-slate-400">
            Показано {{ meta.from }}–{{ meta.to }} из {{ meta.total }}
        </p>
        <div class="flex gap-1">
            <button
                v-for="link in links"
                :key="link.label"
                :disabled="!link.url || link.active"
                class="rounded px-3 py-1 text-sm transition"
                :class="link.active
                    ? 'bg-mayak-cyan text-mayak-dark font-semibold'
                    : link.url
                        ? 'text-slate-300 hover:bg-slate-700'
                        : 'text-slate-600 cursor-not-allowed'"
                @click="link.url && emit('page-change', new URL(link.url).searchParams.get('page'))"
                v-html="link.label"
            />
        </div>
    </div>
</template>
