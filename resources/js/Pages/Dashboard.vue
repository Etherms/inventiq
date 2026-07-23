<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import DashboardStatsGrid from '@/Components/Dashboard/TopCard/DashboardStatsGrid.vue'
import { dashboardStats } from '@/data/dashboard-stats'
</script>

<template>
    <AppLayout
        title="Dashboard"
        :description="`Good Morning ${user?.name}.`"
    >
            <DashboardStatsGrid :stats="dashboardStats" />
    </AppLayout>
</template>