<script setup lang="ts">
import { ref, computed } from 'vue';

const props = defineProps<{
    loading: boolean;
}>();

const emit = defineEmits<{
    submit: [body: string];
}>();

const body = ref('');

const remaining = computed(() => Math.max(0, 500 - body.value.length));

const handleSubmit = () => {
    if (body.value.trim().length === 0) {
        return;
    }
    emit('submit', body.value.trim());
    body.value = '';
};
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
            <h3 class="text-sm font-semibold text-gray-900">Kirim Komentar</h3>
            <span class="text-xs text-gray-500">{{ body.length }} dari 500 karakter</span>
        </div>

        <textarea
            v-model="body"
            rows="4"
            class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-none transition"
            placeholder="Tulis pesan Anda..."
            :disabled="loading"
        ></textarea>

        <button
            @click="handleSubmit"
            class="mt-3 sm:mt-0 w-full sm:w-auto px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed transition"
            :disabled="loading || body.trim().length === 0 || body.length > 500"
        >
            {{ loading ? 'Memuat...' : 'Kirim Komentar' }}
        </button>
    </div>
</template>
