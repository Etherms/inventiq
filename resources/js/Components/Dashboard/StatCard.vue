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
    <div class="bg-white p-6 rounded-lg shadow">
        <p class="text-sm text-gray-500">{{ label }}</p>

        <h2
            class="text-3xl font-bold mt-2"
            :class="danger ? 'text-red-600' : 'text-gray-800'"
        >
            {{ value }}
        </h2>
    </div>
</template>