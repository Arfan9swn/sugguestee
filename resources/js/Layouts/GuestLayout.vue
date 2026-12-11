<script setup lang="ts">
defineProps<{
    title?: string;
}>();
</script>

<template>
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-indigo-500 to-indigo-500 px-4 py-6 sm:px-6 lg:px-8"
    >
        <div class="w-full max-w-md bg-white rounded-xl shadow-xl p-8 sm:p-10">
            <div class="mx-auto">
                <slot />
            </div>
        </div>
    </div>
</template>
