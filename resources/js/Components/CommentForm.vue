<script setup lang="ts">
import { computed } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps<{
    loading: boolean;
}>();

const emit = defineEmits<{
    submit: [body: string];
}>();

const form = useForm({
    body: '',
});

const remaining = computed(() => Math.max(0, 500 - form.body.length));

const handleSubmit = () => {
    if (form.body.trim().length === 0) {
        return;
    }
    emit('submit', form.body.trim());
};
</script>

<template>
    <div class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
            <h3 class="text-sm font-semibold text-gray-900">Kirim Komentar</h3>
            <span class="text-xs text-gray-500">{{ form.body.length }} dari 500 karakter</span>
        </div>

        <textarea
            v-model="form.body"
            rows="4"
            class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-none transition"
            placeholder="Tulis pesan Anda..."
            :disabled="loading"
        ></textarea>

        <button
            @click="handleSubmit"
            class="mt-3 sm:mt-0 w-full sm:w-auto px-4 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed transition"
            :disabled="loading || form.body.trim().length === 0 || form.body.length > 500"
        >
            {{ loading ? 'Memuat...' : 'Kirim Komentar' }}
        </button>

        <p v-if="form.errors.body" class="mt-2 text-sm text-red-600">{{ form.errors.body }}</p>
    </div>
</template>
