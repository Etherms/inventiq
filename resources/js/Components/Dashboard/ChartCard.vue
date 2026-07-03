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
        class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 flex flex-col transition hover:shadow-md"
        :class="fullWidth ? 'lg:col-span-2 h-[430px]' : 'h-[380px]'"
    >
        <div class="flex items-center justify-between mb-4 flex-shrink-0">
            <h2 class="text-base font-semibold text-gray-900">
                {{ title }}
            </h2>
        </div>

        <div class="flex-1 relative min-h-0">
            <slot />
        </div>
    </div>
</template>