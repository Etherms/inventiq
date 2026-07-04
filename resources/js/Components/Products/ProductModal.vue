<script setup>
defineProps({
    show: Boolean,
    title: {
        type: String,
        default: 'Product',
    },
})

const emit = defineEmits(['close'])
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm"
    >
        <div
            class="max-h-[90vh] w-full max-w-md overflow-y-auto rounded-xl border border-gray-200 bg-white shadow-xl transition-colors dark:border-[#323F45] dark:bg-[#171C26]"
        >
            <div
                class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-200 bg-white px-6 py-4 dark:border-[#323F45] dark:bg-[#171C26]"
            >
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    {{ title }}
                </h2>

                <button
                    type="button"
                    @click="emit('close')"
                    class="rounded-md p-1 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-[#243858] dark:hover:text-white"
                >
                    ✕
                </button>
            </div>

            <div class="p-6 text-gray-700 dark:text-gray-300">
                <slot />
            </div>
        </div>
    </div>
</template>