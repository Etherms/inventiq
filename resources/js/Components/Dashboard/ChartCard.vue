<script setup>
defineProps({
    title: String,
    fullWidth: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <div
        class="bg-white dark:bg-[#171C26]  transition border border-gray-200 dark:border-[#323F45] rounded-xl shadow-sm p-6 flex flex-col transition hover:shadow-md"
        :class="fullWidth ? 'lg:col-span-2 h-[430px]' : 'h-[380px]'"
    >
        <div class="flex items-center justify-between mb-4 flex-shrink-0">
            <h2 class="text-base font-semibold text-gray-900 dark:text-white transition">
                {{ title }}
            </h2>
        </div>

        <div class="flex-1 relative min-h-0">
            <slot />
        </div>
    </div>
</template>