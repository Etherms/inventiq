<script setup>
import StatCard from './StatCard.vue'

defineProps({
    stats: {
        type: Object,
        required: true,
    },
})
</script>

<template>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <StatCard label="Total Products" :value="stats.totalProducts" />
        <StatCard label="Total Categories" :value="stats.totalCategories" />
        <StatCard label="Total Suppliers" :value="stats.totalSuppliers" />
        <StatCard label="Low Stock Items" :value="stats.lowStockItems" danger />
    </div>
</template>