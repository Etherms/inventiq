<script setup>
import {
    computed,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from 'vue'
import { usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DashboardStatsGrid from '@/Components/Dashboard/TopCard/DashboardStatsGrid.vue'
import { dashboardStatsConfig } from '@/data/dashboard-stats'

const props = defineProps({
    dashboardStats: {
        type: Object,
        required: true,
    },
})

const page = usePage()

const user = computed(() => page.props.auth?.user)

const liveStats = ref({
    ...props.dashboardStats,
})

/*
 * Keep local data synchronized when Inertia reloads the page
 * or updates the dashboard prop.
 */
watch(
    () => props.dashboardStats,
    (newStats) => {
        liveStats.value = {
            ...newStats,
        }
    },
    {
        deep: true,
    }
)

const stats = computed(() => {
    return dashboardStatsConfig.map((config) => {
        const serverStat = liveStats.value[config.key]

        return {
            ...config,
            value: Number(serverStat?.value ?? 0),
            percentage: Number(serverStat?.percentage ?? 0),
            direction: serverStat?.direction ?? 'neutral',
            dateRange:
                serverStat?.dateRange ??
                'No previous comparison',
            selectedRange: serverStat?.selectedRange ?? null,
            hasComparison:
                serverStat?.hasComparison ?? false,
        }
    })
})

onMounted(() => {
    window.Echo
        .private('dashboard.inventory')
        .listen(
            '.dashboard.inventory.updated',
            (event) => {
                console.log(
                    'Dashboard inventory update received:',
                    event
                )

                liveStats.value = {
                    ...event.stats,
                }
            }
        )
})

onBeforeUnmount(() => {
    window.Echo.leave('dashboard.inventory')
})
</script>

<template>
    <AppLayout
        title="Dashboard"
        :description="`Good Morning ${user?.name ?? 'User'}.`"
    >
        <DashboardStatsGrid :stats="stats" />
    </AppLayout>
</template>