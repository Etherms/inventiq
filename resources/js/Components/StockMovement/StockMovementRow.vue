<script setup>
defineProps({
    movement: {
        type: Object,
        required: true,
    },
})

defineEmits(['click'])

function formatDate(date) {
    return new Date(date).toLocaleString()
}
</script>

<template>
    <tr
        @click="$emit('click')"
        class="cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-[#243858]"
    >
        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
            {{ formatDate(movement.created_at) }}
        </td>

        <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
            {{ movement.product?.name || 'Unknown product' }}
        </td>

        <td class="px-4 py-3">
            <span
                class="rounded-full px-3 py-1 text-xs font-medium"
                :class="
                    movement.type === 'in'
                        ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300'
                        : 'bg-orange-100 text-orange-700 dark:bg-orange-900/40 dark:text-orange-300'
                "
            >
                {{ movement.type === 'in' ? 'Stock In' : 'Stock Out' }}
            </span>
        </td>

        <td
            class="px-4 py-3 font-medium"
            :class="
                movement.type === 'in'
                    ? 'text-green-600 dark:text-green-400'
                    : 'text-orange-600 dark:text-orange-400'
            "
        >
            {{ movement.type === 'in' ? '+' : '-' }}{{ movement.quantity }}
        </td>

        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
            {{ movement.previous_stock }}
        </td>

        <td class="px-4 py-3 text-gray-900 dark:text-white">
            {{ movement.new_stock }}
        </td>

        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
            {{ movement.user?.name || 'System' }}
        </td>

        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">
            {{ movement.ref_number || '—' }}
        </td>
    </tr>
</template>