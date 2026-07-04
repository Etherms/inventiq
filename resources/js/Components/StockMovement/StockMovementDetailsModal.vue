<script setup>
defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    movement: {
        type: Object,
        default: null,
    },
})

const emit = defineEmits(['close'])

function formatDate(date) {
    if (!date) return '—'
    return new Date(date).toLocaleString()
}
</script>

<template>
    <div
        v-if="show && movement"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm"
    >
        <div
            class="w-full max-w-lg rounded-xl border border-gray-200 bg-white shadow-xl transition-colors dark:border-[#323F45] dark:bg-[#171C26]"
        >
            <div
                class="flex items-center justify-between border-b border-gray-200 px-6 py-4 dark:border-[#323F45]"
            >
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                    Stock Movement Details
                </h2>

                <button
                    type="button"
                    @click="emit('close')"
                    class="rounded-md p-1 text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-[#243858] dark:hover:text-white"
                >
                    ✕
                </button>
            </div>

            <div class="space-y-4 p-6">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Product
                    </p>
                    <p class="font-medium text-gray-900 dark:text-white">
                        {{ movement.product?.name || 'Unknown product' }}
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Movement Type
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.type === 'in' ? 'Stock In' : 'Stock Out' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Quantity
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.type === 'in' ? '+' : '-' }}{{ movement.quantity }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Previous Stock
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.previous_stock }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            New Stock
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.new_stock }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            User
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.user?.name || 'System' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Reference
                        </p>
                        <p class="font-medium text-gray-900 dark:text-white">
                            {{ movement.ref_number || '—' }}
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Notes
                    </p>
                    <p class="text-gray-700 dark:text-gray-300">
                        {{ movement.notes || 'No notes provided.' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Date Created
                    </p>
                    <p class="text-gray-700 dark:text-gray-300">
                        {{ formatDate(movement.created_at) }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>