<script setup>
defineProps({
    show: Boolean,
    title: {
        type: String,
        default: 'Category',
    },
})

const emit = defineEmits(['close'])
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4"
    >
        <div class="w-full max-w-md rounded-xl bg-white shadow-lg dark:bg-[#171C26]">
            <div class="flex items-center justify-between border-b px-6 py-4 dark:border-white">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ title }}
                </h2>

                <button
                    type="button"
                    @click="emit('close')"
                    class="text-gray-500 hover:text-gray-900 dark:text-white dark:hover:text-[#f3f3f3] cursor-pointer"
                >
                    ✕
                </button>
            </div>

            <div class="p-6">
                <slot />
            </div>
        </div>
    </div>
</template>