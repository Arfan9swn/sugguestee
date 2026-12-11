<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';

import GuestLayout from '@/Layouts/GuestLayout.vue';

interface Props {
    flash: { success?: string; error?: string };
}

const props = defineProps<Props>();

const form = useForm({
    name: '',
    phone: '',
});

const handleSubmit = () => {
    form.post('/login', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Masuk" />
    <GuestLayout>
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Masuk</h1>
            <p class="text-gray-600 mt-1">
                Silakan masuk dengan nama dan nomor telepon Anda.
            </p>
        </div>

        <!-- Flash messages -->
        <div
            v-if="props.flash.success"
            class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 text-center"
        >
            {{ props.flash.success }}
        </div>
        <div
            v-if="props.flash.error"
            class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 text-center"
        >
            {{ props.flash.error }}
        </div>

        <form @submit.prevent="handleSubmit" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                <input
                    id="name"
                    v-model="form.name"
                    type="text"
                    placeholder="Nama"
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    :class="{ 'border-red-500': form.errors.name }"
                />
                <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">
                    {{ form.errors.name }}
                </p>
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1"
                    >Nomor Telepon</label
                >
                <input
                    id="phone"
                    v-model="form.phone"
                    type="tel"
                    placeholder="Contoh: 08123456789"
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                    :class="{ 'border-red-500': form.errors.phone }"
                />
                <p v-if="form.errors.phone" class="mt-1 text-sm text-red-600">
                    {{ form.errors.phone }}
                </p>
            </div>

            <button
                type="submit"
                class="w-full py-3 px-4 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 rounded-lg disabled:opacity-70 disabled:cursor-not-allowed transition"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Memuat...' : 'Masuk' }}
            </button>
        </form>
    </GuestLayout>
</template>
