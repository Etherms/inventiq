<script setup>
import { ArrowUpDown, ArrowUp, ArrowDown } from 'lucide-vue-next'

defineProps({
    columns: {
        type: Array,
        required: true,
    },
    sortBy: {
        type: String,
        default: '',
    },
    sortDirection: {
        type: String,
        default: 'asc',
    },
})

defineEmits(['sort'])
</script>

<template>
    <thead
        class="bg-white dark:bg-[#243858] text-xs uppercase text-black dark:text-white border-b-2 border-gray-200 dark:border-0 transition-colors"
    >
        <tr>
            <th
                v-for="column in columns"
                :key="column.key"
                :class="[
                    'px-4 py-3 transition-colors',
                    column.class || '',
                    column.sortable
                        ? 'cursor-pointer select-none hover:bg-gray-100 dark:hover:bg-[#30486d]'
                        : ''
                ]"
                @click="column.sortable ? $emit('sort', column.key) : null"
            >
                <div
                    class="flex items-center gap-1"
                    :class="column.align === 'right' ? 'justify-end' : ''"
                >
                    <span>{{ column.label }}</span>

                    <ArrowUp
                        v-if="sortBy === column.key && sortDirection === 'asc'"
                        class="h-3 w-3 text-gray-700 dark:text-white"
                    />

                    <ArrowDown
                        v-else-if="sortBy === column.key && sortDirection === 'desc'"
                        class="h-3 w-3 text-gray-700 dark:text-white"
                    />

                    <ArrowUpDown
                        v-else-if="column.sortable"
                        class="h-3 w-3 text-gray-400 dark:text-gray-300"
                    />
                </div>
            </th>
        </tr>
    </thead>
</template>