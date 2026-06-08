<script setup>
import { X } from 'lucide-vue-next';

defineProps({
    show: Boolean,
    title: String,
    maxWidth: { type: String, default: '2xl' },
});

const emit = defineEmits(['close']);

const widths = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-xl',
    '2xl': 'max-w-2xl',
    '3xl': 'max-w-3xl',
    '4xl': 'max-w-4xl',
};
</script>

<template>
    <Teleport to="body">
        <Transition leave-active-class="duration-200">
            <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex min-h-screen items-center justify-center p-4">
                    <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="emit('close')" />
                    <div
                        class="relative w-full rounded-xl border border-slate-700 bg-slate-800 shadow-2xl"
                        :class="widths[maxWidth]"
                    >
                        <div class="flex items-center justify-between border-b border-slate-700 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white">{{ title }}</h3>
                            <button class="text-slate-400 hover:text-white" @click="emit('close')">
                                <X class="h-5 w-5" />
                            </button>
                        </div>
                        <div class="px-6 py-4">
                            <slot />
                        </div>
                        <div v-if="$slots.footer" class="border-t border-slate-700 px-6 py-4">
                            <slot name="footer" />
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
