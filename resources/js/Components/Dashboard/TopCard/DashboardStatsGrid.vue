<script setup>
import DashboardStatCard from './DashboardStatCard.vue'

defineProps({
    stats: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>
    <section aria-labelledby="dashboard-statistics-title">
        <div
            v-if="stats.length"
            class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5"
        >
            <DashboardStatCard
                v-for="stat in stats"
                :key="stat.key"
                :name="stat.name"
                :icon="stat.icon"
                :icon-classes="stat.iconClasses"
                :value="stat.value"
                :percentage="stat.percentage"
                :direction="stat.direction"
                :date-range="stat.dateRange"
                :value-type="stat.valueType"
                :currency="stat.currency"
                :inverse-trend="stat.inverseTrend"
            />
        </div>

        <div
            v-else
            class="rounded-xl border border-dashed border-gray-300 bg-white p-8 text-center dark:border-gray-700 dark:bg-gray-900"
        >
            <p class="text-sm text-gray-500 dark:text-gray-400">
                No dashboard statistics are currently available.
            </p>
        </div>
    </section>
</template>