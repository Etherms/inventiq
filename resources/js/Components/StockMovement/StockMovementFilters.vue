<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { VueDatePicker } from '@vuepic/vue-datepicker'
import '@vuepic/vue-datepicker/dist/main.css'

const filters = defineModel('filters', {
    type: Object,
    required: true,
})

defineEmits(['reset'])

const isDark = ref(false)
let observer = null

function updateTheme() {
    isDark.value = document.documentElement.classList.contains('dark')
}

onMounted(() => {
    updateTheme()

    observer = new MutationObserver(updateTheme)

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['class'],
    })
})

onUnmounted(() => {
    observer?.disconnect()
})
</script>
<template>
    <div
        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition-colors dark:border-[#323F45] dark:bg-[#171C26]"
    >
        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <input
                    v-model="filters.search"
                    type="search"
                    placeholder="Search product, SKU, or reference no."
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 transition-colors focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900 dark:border-[#323F45] dark:bg-[#243858] dark:text-white dark:placeholder:text-gray-400 dark:focus:border-[#5BA3D0] dark:focus:ring-[#5BA3D0]"
                />
            </div>

            <div>
                <VueDatePicker
                    v-model="filters.date_range"
                    range
                    partial-range
                    :enable-time-picker="false"
                    placeholder="Select date or date range"
                    format="yyyy-MM-dd"
                    model-type="yyyy-MM-dd"
                    :dark="isDark"
                />
            </div>

            <div>
                <button
                    type="button"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-[#323F45] dark:text-white dark:hover:bg-[#243858]"
                    @click="$emit('reset')"
                >
                    Reset Filters
                </button>
            </div>
        </div>
    </div>
</template>