<script setup>
import { useToastStore } from '@/stores/toast';
import { CheckCircle, X, XCircle } from 'lucide-vue-next';

const toast = useToastStore();
</script>

<template>
    <div class="fixed bottom-4 right-4 z-[100] flex flex-col gap-2">
        <TransitionGroup name="toast">
            <div
                v-for="t in toast.toasts"
                :key="t.id"
                class="flex min-w-[280px] items-center gap-3 rounded-lg border px-4 py-3 shadow-xl"
                :class="t.type === 'success'
                    ? 'border-mayak-cyan/30 bg-slate-800 text-mayak-light'
                    : 'border-red-500/30 bg-slate-800 text-red-300'"
            >
                <CheckCircle v-if="t.type === 'success'" class="h-5 w-5 shrink-0 text-mayak-cyan" />
                <XCircle v-else class="h-5 w-5 shrink-0 text-red-400" />
                <span class="flex-1 text-sm">{{ t.message }}</span>
                <button class="text-slate-400 hover:text-white" @click="toast.remove(t.id)">
                    <X class="h-4 w-4" />
                </button>
            </div>
        </TransitionGroup>
    </div>
</template>

<style scoped>
.toast-enter-active, .toast-leave-active { transition: all 0.3s ease; }
.toast-enter-from, .toast-leave-to { opacity: 0; transform: translateX(100%); }
</style>
