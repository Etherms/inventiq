<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import DataTable from '../Components/Global/DataTable.vue'
import ProductFormModal from '../Components/Products/ProductFormModal.vue'
import { computed, onMounted, onUnmounted } from 'vue'
import { Search, Pencil, Trash2, Plus, Minus, Upload, Download } from 'lucide-vue-next'
import { useProducts } from '../Composables/Products/useProducts.js'

const {
    loading,
    products,
    pagination,
    fileInput,
    search,
    sortBy,
    sortDirection,
    selectedProduct,
    success,
    showCreateModal,
    showEditModal,
    showStockInModal,
    showStockOutModal,
    categories,
    suppliers,
    columns,

    fetchProducts,
    sortProducts,
    openStockIn,
    openStockOut,
    editProduct,
    deleteProduct,
    exportProducts,
    openImport,
    importProducts,
    handleStockInSaved,
    handleStockOutSaved,
    handleProductCreated,
    handleProductUpdated,
} = useProducts()

const activeModal = computed(() => {
    if (showCreateModal.value) return 'create'
    if (showEditModal.value) return 'edit'
    if (showStockInModal.value) return 'stockIn'
    if (showStockOutModal.value) return 'stockOut'

    return null
})

function closeProductModal() {
    showCreateModal.value = false
    showEditModal.value = false
    showStockInModal.value = false
    showStockOutModal.value = false
}

function handleProductModalSuccess(mode) {
    if (mode === 'create') handleProductCreated()
    if (mode === 'edit') handleProductUpdated()
    if (mode === 'stockIn') handleStockInSaved()
    if (mode === 'stockOut') handleStockOutSaved()
}

onMounted(() => {
    fetchProducts()
})

onUnmounted(() => {
    window.Echo.leave('inventory')
})
</script>

<template>
    <AppLayout
        title="Products"
        description="Manage your product inventory."
    >
        <div class="space-y-6">
            <div
                v-if="success"
                class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
            >
                {{ success }}
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center rounded-xl dark:bg-[#171C26] dark:border-white border-[#949494] border-2 px-2 py-4 shadow-sm w-100">
                    <Search class="h-4 w-4 dark:text-white text-[#0e0e0e]" />

                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search products..."
                        class="ml-2 w-full text-sm outline-none dark:text-white text-[#0e0e0e]"
                    >
                </div>

                <div class="flex flex-wrap gap-2">
                    <input
                        ref="fileInput"
                        type="file"
                        accept=".csv"
                        class="hidden"
                        @change="importProducts"
                    >

                    <button
                        @click="openImport"
                        class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:text-white dark:hover:bg-[#243858] cursor-pointer"
                    >
                        <Upload class="h-4 w-4" />
                        Import
                    </button>

                    <button
                        @click="exportProducts"
                        class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:text-white dark:hover:bg-[#243858] cursor-pointer"
                    >
                        <Download class="h-4 w-4" />
                        Export
                    </button>

                    <button
                        @click="showCreateModal = true"
                        class="rounded-lg bg-gray-900 dark:bg-[#FF8D01] dark:hover:bg-[#be6b05] dark:text-black transition px-4 py-2 text-sm font-medium text-white hover:bg-gray-800 cursor-pointer"
                    >
                        + Create Product
                    </button>
                </div>
            </div>

            <div class="overflow-hidden rounded-xl bg-white shadow-sm">
                <DataTable
                    :rows="products"
                    :columns="columns"
                    :loading="loading"
                    :pagination="pagination"
                    :sort-by="sortBy"
                    :sort-direction="sortDirection"
                    loading-message="Loading products..."
                    empty-message="No products found."
                    @sort="sortProducts"
                    @page-change="fetchProducts"
                >
                    <template #cell-selling_price="{ value }">
                        ₱{{ Number(value).toFixed(2) }}
                    </template>

                    <template #cell-supplier="{ row }">
                        {{ row.supplier?.name || 'No supplier' }}
                    </template>

                    <template #cell-category="{ row }">
                        {{ row.category?.name || 'No category' }}
                    </template>

                    <template #cell-status="{ row }">
                        <span
                            class="rounded-full px-2 py-1 text-xs font-medium"
                            :class="row.status ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                        >
                            {{ row.status ? 'Available' : 'Unavailable' }}
                        </span>
                    </template>

                    <template #cell-actions="{ row }">
                        <div class="flex justify-end gap-2">
                            <button
                                type="button"
                                @click="openStockIn(row)"
                                class="rounded-lg border p-2 text-green-600 hover:bg-green-50 dark:hover:bg-[#000000] cursor-pointer"
                                title="Stock In"
                            >
                                <Plus class="h-4 w-4" />
                            </button>

                            <button
                                type="button"
                                @click="openStockOut(row)"
                                class="rounded-lg border p-2 text-orange-600 hover:bg-orange-50 dark:hover:bg-[#000000] cursor-pointer"
                                title="Stock Out"
                            >
                                <Minus class="h-4 w-4" />
                            </button>

                            <button
                                type="button"
                                @click="editProduct(row)"
                                class="rounded-lg border p-2 text-gray-600 hover:bg-gray-100 dark:hover:bg-[#000000] cursor-pointer"
                                title="Edit"
                            >
                                <Pencil class="h-4 w-4" />
                            </button>

                            <button
                                type="button"
                                @click="deleteProduct(row)"
                                class="rounded-lg border p-2 text-red-600 hover:bg-red-50 dark:hover:bg-[#000000] cursor-pointer"
                                title="Delete"
                            >
                                <Trash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </template>
                </DataTable>
            </div>
        </div>

        <ProductFormModal
            v-if="activeModal"
            :show="true"
            :mode="activeModal"
            :product="selectedProduct"
            :categories="categories"
            :suppliers="suppliers"
            @close="closeProductModal"
            @success="handleProductModalSuccess"
        />
    </AppLayout>
</template>