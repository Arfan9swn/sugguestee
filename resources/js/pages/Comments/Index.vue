<script setup lang="ts">
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';

import AppLayout from '@/Layouts/AppLayout.vue';
import CommentForm from '@/Components/CommentForm.vue';
import CommentCard from '@/Components/CommentCard.vue';
import Pagination from '@/Components/Pagination.vue';
import ConfirmModal from '@/Components/ConfirmModal.vue';
import CommentIcon from '@/Components/Icons/CommentIcon.vue';

import type { Comment } from '@/types/comment';

interface Props {
    comments: {
        data: Comment[];
        current_page: number;
        last_page: number;
        per_page: number;
        total: number;
    };
    auth: { user: { id: number; name: string; masked_phone: string } | null };
    flash: { success?: string; error?: string };
}

const props = defineProps<Props>();

const form = useForm({ body: '' });

const deletePending = ref(false);
const commentToDelete = ref<Comment | null>(null);
const showDeleteModal = ref(false);

const isOwn = (comment: Comment) => comment.user_id === props.auth.user?.id;

const handleCreate = (body: string) => {
    form.body = body;
    form.post('/comments', {
        onSuccess: () => form.reset(),
    });
};

const handleUpdate = (comment: Comment) => {
    router.put(`/comments/${comment.id}`, {
        body: comment.body,
    });
};

const handlePageChange = (page: number) => {
    router.get('/comments?page=' + page);
};

const handleDeleteOpen = (comment: Comment) => {
    commentToDelete.value = comment;
    showDeleteModal.value = true;
};

const handleDeleteConfirm = () => {
    if (!commentToDelete.value) {
        return;
    }
    deletePending.value = true;
    router.delete(`/comments/${commentToDelete.value.id}`, {
        onSuccess: () => {
            deletePending.value = false;
            showDeleteModal.value = false;
            commentToDelete.value = null;
        },
        onError: () => {
            deletePending.value = false;
        },
    });
};
</script>

<template>
    <Head title="Komentar" />
    <AppLayout :user="props.auth.user">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <!-- Flash messages -->
            <div
                v-if="props.flash.success"
                class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
            >
                {{ props.flash.success }}
            </div>
            <div
                v-if="props.flash.error"
                class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"
            >
                {{ props.flash.error }}
            </div>

            <!-- Comment submission form -->
            <CommentForm :loading="form.processing" @submit="handleCreate" />

            <!-- Comments feed -->
            <div class="mt-8 space-y-4">
                <div v-if="comments.data.length === 0" class="text-center py-12">
                    <CommentIcon class="w-12 h-12 text-gray-400 mx-auto mb-3" aria-hidden="true" />
                    <h3 class="text-lg font-semibold text-gray-900">Belum ada komentar</h3>
                    <p class="text-gray-500">Jadilah yang pertama menulis!</p>
                </div>

                <CommentCard
                    v-for="comment in comments.data"
                    :key="comment.id"
                    :comment="comment"
                    :can-edit="isOwn(comment)"
                    :can-delete="isOwn(comment)"
                    @update="handleUpdate"
                    @delete="handleDeleteOpen"
                />
            </div>

            <!-- Pagination -->
            <Pagination
                :current-page="comments.current_page"
                :last-page="comments.last_page"
                @change="handlePageChange"
            />
        </div>

        <!-- Delete confirmation modal -->
        <ConfirmModal
            :show="showDeleteModal"
            title="Hapus Komentar"
            message="Apakah Anda yakin ingin menghapus komentar ini? Tindakan ini tidak dapat dibatalkan."
            confirm-label="Ya, Hapus"
            cancel-label="Batal"
            :loading="deletePending"
            @confirm="handleDeleteConfirm"
            @close="showDeleteModal = false"
        />
    </AppLayout>
</template>
