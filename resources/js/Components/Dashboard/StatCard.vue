<script setup>
defineProps({
    label: String,
    value: [String, Number],
    danger: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <div
        class="rounded-lg border border-gray-200 bg-white p-6 shadow transition
            dark:border-[#323F45]
            dark:bg-[linear-gradient(125deg,_rgba(42,123,155,1)_0%,_rgba(20,42,60,1)_50%,_rgba(23,28,38,1)_100%)]"
    >
        <p class="text-sm text-gray-500 dark:text-[#e4e4e4]">
            {{ label }}
        </p>

        <h2
            class="mt-2 text-3xl font-bold"
            :class="
                danger
                    ? 'text-red-600 dark:text-red-400'
                    : 'text-gray-800 dark:text-white'
            "
        >
            {{ value }}
        </h2>
    </div>
</template>