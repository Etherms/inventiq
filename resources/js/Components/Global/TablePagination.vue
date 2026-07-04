<script setup>
defineProps({
    pagination: {
        type: Object,
        default: () => ({}),
    },
})

defineEmits(['page-change'])
</script>

<template>
    <div
        v-if="pagination.last_page > 1"
        class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 transition dark:border-[#243858] dark:bg-[#171C26]"
    >
        <button
            type="button"
            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50 dark:border-[#323F45] dark:text-[#e4e4e4] dark:hover:bg-[#243858] cursor-pointer"
            :disabled="!pagination.prev_page_url"
            @click="$emit('page-change', pagination.current_page - 1)"
        >
            Previous
        </button>

        <span class="text-sm text-gray-600 dark:text-[#e4e4e4]">
            Page {{ pagination.current_page }} of {{ pagination.last_page }}
        </span>

        <button
            type="button"
            class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50 dark:border-[#323F45] dark:text-[#e4e4e4] dark:hover:bg-[#243858] cursor-pointer"
            :disabled="!pagination.next_page_url"
            @click="$emit('page-change', pagination.current_page + 1)"
        >
            Next
        </button>
    </div>
</template>