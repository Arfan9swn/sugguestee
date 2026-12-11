<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';

import SignOutIcon from '@/Components/Icons/SignOutIcon.vue';
import UserIcon from '@/Components/Icons/UserIcon.vue';
import PhoneIcon from '@/Components/Icons/PhoneIcon.vue';

const props = defineProps<{
    user: { id: number; name: string; masked_phone: string } | null;
}>();

const emit = defineEmits<{
    logout: [];
}>();

const form = useForm({});

const handleLogout = (event: Event) => {
    event.preventDefault();
    form.post('/logout', {
        preserveScroll: true,
        onSuccess: () => emit('logout'),
    });
};
</script>

<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navbar -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold text-indigo-600 tracking-tight">Sugguestee</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="hidden md:flex items-center gap-3 text-sm text-gray-700">
                            <UserIcon class="w-4 h-4 text-gray-500" aria-hidden="true" />
                            <span>{{ user?.name }}</span>
                            <PhoneIcon class="w-4 h-4 text-gray-500" aria-hidden="true" />
                            <span class="text-gray-500">{{ user?.masked_phone }}</span>
                        </div>
                        <button
                            @click="handleLogout"
                            class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition"
                            :disabled="form.processing"
                        >
                            <SignOutIcon class="w-4 h-4" aria-hidden="true" />
                            <span>Keluar</span>
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <slot />
        </main>
    </div>
</template>
