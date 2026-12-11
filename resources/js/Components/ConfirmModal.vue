<script setup lang="ts">
const props = defineProps<{
    show: boolean;
    title?: string;
    message?: string;
    confirmLabel?: string;
    cancelLabel?: string;
    loading: boolean;
}>();

const emit = defineEmits<{
    confirm: [];
    close: [];
}>();
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center">
        <div
            class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
            @click="emit('close')"
        />
        <div class="bg-white rounded-xl p-6 md:p-8 w-full max-w-md shadow-xl relative z-10">
            <h3 class="text-lg font-bold text-gray-900">{{ title || 'Konfirmasi' }}</h3>
            <p class="mt-2 text-gray-600">{{ message || 'Apakah Anda yakin?' }}</p>
            <div class="mt-6 flex justify-end gap-2">
                <button
                    @click="emit('close')"
                    class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded transition"
                >
                    {{ cancelLabel || 'Batal' }}
                </button>
                <button
                    @click="emit('confirm')"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 rounded disabled:opacity-70 disabled:cursor-not-allowed transition"
                    :disabled="loading"
                >
                    {{ loading ? 'Memuat...' : (confirmLabel || 'Ya, Hapus') }}
                </button>
            </div>
        </div>
    </div>
</template>
