<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

import DashboardStats from '@/Components/Dashboard/DashboardStats.vue'
import ChartCard from '@/Components/Dashboard/ChartCard.vue'
import { useDashboardCharts } from '@/Composables/useDashboardCharts'

import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    ArcElement,
    CategoryScale,
    LinearScale,
} from 'chart.js'

import { Bar, Doughnut } from 'vue-chartjs'

ChartJS.register(
    Title,
    Tooltip,
    Legend,
    BarElement,
    ArcElement,
    CategoryScale,
    LinearScale
)

const page = usePage()

const user = computed(() => page.props.auth.user)
const stats = computed(() => page.props.stats)

const {
    chartOptions,
    doughnutOptions,
    stockMovementChart,
    inventoryValueByCategory,
    productsByCategory,
    productsBySupplier,
    lowStockProducts,
} = useDashboardCharts(page)
</script>

<template>
    <AppLayout
        title="Inventory Dashboard"
        :description="`Welcome back, ${user?.name}.`"
    >
        <div class="space-y-6">

            <DashboardStats :stats="stats" />

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <ChartCard title="Stock In vs Stock Out">
                    <Bar :data="stockMovementChart" :options="chartOptions" />
                </ChartCard>

                 <ChartCard title="Products by Category">
                    <Doughnut :data="productsByCategory" :options="doughnutOptions" />
                </ChartCard>

                <ChartCard title="Products by Supplier">
                    <Doughnut :data="productsBySupplier" :options="doughnutOptions" />
                </ChartCard>

                <ChartCard title="Inventory Value by Category">
                    <Bar :data="inventoryValueByCategory" :options="chartOptions" />
                </ChartCard>

                <ChartCard title="Low Stock Products" full-width>
                    <Bar :data="lowStockProducts" :options="chartOptions" />
                </ChartCard>
            </div>
        </div>
    </AppLayout>
</template>