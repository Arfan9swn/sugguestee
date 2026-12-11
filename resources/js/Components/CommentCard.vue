<script setup lang="ts">
import { ref } from 'vue';
import type { Comment } from '@/types/comment';

import { formatRelativeTime } from '@/lib/date';
import TrashIcon from '@/Components/Icons/TrashIcon.vue';
import EditIcon from '@/Components/Icons/EditIcon.vue';

const props = defineProps<{
    comment: Comment;
    canEdit: boolean;
    canDelete: boolean;
}>();

const emit = defineEmits<{
    update: [comment: Comment];
    delete: [comment: Comment];
}>();

const editing = ref(false);
const editedBody = ref(props.comment.body);

const startEdit = () => {
    editing.value = true;
};

const saveEdit = () => {
    if (!editedBody.value.trim()) {
        return;
    }
    emit('update', { ...props.comment, body: editedBody.value.trim() });
    editing.value = false;
};
</script>

<template>
    <div
        class="rounded-xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition hover:border-gray-300"
    >
        <!-- Header: author + time -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2 mb-2">
            <div class="flex items-center gap-2">
                <span class="text-sm font-semibold text-gray-900">{{ comment.user.name }}</span>
                <span class="text-xs text-gray-500">{{ comment.user.masked_phone }}</span>
            </div>
            <span class="text-xs text-gray-400"
                >{{ formatRelativeTime(comment.created_at) }}</span
            >
        </div>

        <!-- Body -->
        <p class="text-gray-800 leading-relaxed">{{ comment.body }}</p>

        <!-- Actions -->
        <div class="mt-3 flex items-center gap-2 sm:justify-end">
            <button
                v-if="canEdit"
                @click="startEdit"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:text-indigo-800 hover:underline focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded px-2 py-1.5 transition"
                aria-label="Ubah komentar"
            >
                <EditIcon class="w-3 h-3" aria-hidden="true" />
                <span>Ubah</span>
            </button>
            <button
                v-if="canDelete"
                @click="emit('delete', comment)"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 hover:text-red-800 hover:underline focus:outline-none focus:ring-2 focus:ring-red-500 rounded px-2 py-1.5 transition"
                aria-label="Hapus komentar"
            >
                <TrashIcon class="w-3 h-3" aria-hidden="true" />
                <span>Hapus</span>
            </button>
        </div>

        <!-- Inline edit mode -->
        <div v-if="editing" class="mt-3 pt-3 border-t border-gray-100">
            <textarea
                v-model="editedBody"
                rows="3"
                class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none resize-none transition"
                placeholder="Tulis pesan Anda..."
            ></textarea>
            <div class="mt-2 flex justify-end gap-2">
                <button
                    @click="editing = false"
                    class="px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100 rounded transition"
                >
                    Batal
                </button>
                <button
                    @click="saveEdit"
                    class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded transition"
                >
                    Simpan
                </button>
            </div>
        </div>
    </div>
</template>
