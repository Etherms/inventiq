<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },

    description: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <div
        class="flex flex-col gap-4 py-5 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between"
    >
        <div class="min-w-0">
            <h3 class="text-sm font-medium text-slate-900 dark:text-white">
                {{ title }}
            </h3>

            <p
                v-if="description"
                class="mt-1 max-w-2xl text-sm leading-6 text-slate-500 dark:text-[#e3e3e3]"
            >
                {{ description }}
            </p>
        </div>

        <div class="shrink-0">
            <slot />
        </div>
    </div>
</template>