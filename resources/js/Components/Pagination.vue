<script setup lang="ts">
const props = defineProps<{
    currentPage: number;
    lastPage: number;
}>();

const emit = defineEmits<{
    change: [page: number];
}>();
</script>

<template>
    <div v-if="lastPage > 1" class="mt-8 flex items-center justify-between">
        <button
            :disabled="currentPage === 1"
            @click="emit('change', currentPage - 1)"
            class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition"
        >
            Sebelumnya
        </button>
        <span class="text-sm text-gray-500">Halaman {{ currentPage }} dari {{ lastPage }}</span>
        <button
            :disabled="currentPage === lastPage"
            @click="emit('change', currentPage + 1)"
            class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition"
        >
            Berikutnya
        </button>
    </div>
</template>
