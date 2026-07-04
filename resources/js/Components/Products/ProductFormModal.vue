<script setup>
import { computed, ref, watch } from 'vue'
import axios from 'axios'
import ProductModal from './ProductModal.vue'

const props = defineProps({
    show: Boolean,
    mode: {
        type: String,
        required: true,
    },
    product: {
        type: Object,
        default: null,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    suppliers: {
        type: Array,
        default: () => [],
    },
})

const emit = defineEmits(['close', 'success'])

const loading = ref(false)
const error = ref('')

const form = ref({})

const isCreate = computed(() => props.mode === 'create')
const isEdit = computed(() => props.mode === 'edit')
const isStockIn = computed(() => props.mode === 'stockIn')
const isStockOut = computed(() => props.mode === 'stockOut')
const isProductForm = computed(() => isCreate.value || isEdit.value)
const isStockForm = computed(() => isStockIn.value || isStockOut.value)

const title = computed(() => ({
    create: 'Create Product',
    edit: 'Edit Product',
    stockIn: 'Stock In',
    stockOut: 'Stock Out',
}[props.mode]))

const submitLabel = computed(() => ({
    create: 'Create',
    edit: 'Update',
    stockIn: 'Add Stock',
    stockOut: 'Deduct Stock',
}[props.mode]))

const buttonClass = computed(() => {
    if (isStockIn.value) return 'bg-emerald-600'
    if (isStockOut.value) return 'bg-orange-600'

    return 'bg-gray-900'
})

watch(
    () => [props.mode, props.product, props.show],
    () => {
        if (!props.show) return

        error.value = ''

        if (isProductForm.value) {
            form.value = {
                name: props.product?.name ?? '',
                sku: props.product?.sku ?? '',
                category_id: props.product?.category_id ?? props.product?.category?.id ?? '',
                supplier_id: props.product?.supplier_id ?? props.product?.supplier?.id ?? '',
                description: props.product?.description ?? '',
                cost_price: props.product?.cost_price ?? '',
                selling_price: props.product?.selling_price ?? '',
                stock: props.product?.stock ?? 0,
                reorder_level: props.product?.reorder_level ?? 0,
                status: Boolean(props.product?.status ?? true),
            }
        }

        if (isStockForm.value) {
            form.value = {
                quantity: '',
                ref_number: '',
                notes: '',
            }
        }
    },
    { immediate: true, deep: true }
)

async function submit() {
    loading.value = true
    error.value = ''

    try {
        if (isCreate.value) {
            await axios.post('/api/products', form.value)
        }

        if (isEdit.value) {
            await axios.put(`/api/products/${props.product.id}`, form.value)
        }

        if (isStockIn.value) {
            await axios.post('/stock-in', {
                product_id: props.product.id,
                ...form.value,
            })
        }

        if (isStockOut.value) {
            await axios.post('/stock-out', {
                product_id: props.product.id,
                ...form.value,
            })
        }

        emit('success', props.mode)
        emit('close')
    } catch (e) {
        error.value = e.response?.data?.message || 'Something went wrong.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <ProductModal :show="show" :title="title" @close="emit('close')">
        <form @submit.prevent="submit" class="space-y-4">
            <p v-if="error" class="text-sm text-red-600">
                {{ error }}
            </p>

            <template v-if="isStockForm">
                <p class="text-sm text-gray-600 dark:text-white">
                    Product: <strong>{{ product?.name }}</strong>
                </p>

                <p class="text-sm text-gray-500 dark:text-white">
                    Current stock: {{ product?.stock }}
                </p>

                <input
                    v-model="form.quantity"
                    type="number"
                    min="1"
                    :placeholder="isStockIn ? 'Quantity to add' : 'Quantity to deduct'"
                    class="w-full rounded-lg border px-3 py-2 text-sm outline-none"
                    required
                >

                <input
                    v-model="form.ref_number"
                    type="text"
                    placeholder="Reference number optional"
                    class="w-full rounded-lg border px-3 py-2 text-sm outline-none"
                >

                <textarea
                    v-model="form.notes"
                    rows="3"
                    placeholder="Notes optional"
                    class="w-full rounded-lg border px-3 py-2 text-sm outline-none"
                />
            </template>

            <template v-if="isProductForm">
                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Name</label>
                    <input v-model="form.name" type="text" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">SKU</label>
                    <input v-model="form.sku" type="text" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Category</label>
                    <select v-model="form.category_id" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                        <option value="">Select category</option>
                        <option v-for="category in categories" :key="category.id" :value="Number(category.id)">
                            {{ category.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Supplier</label>
                    <select v-model="form.supplier_id" class="w-full rounded-lg border px-3 py-2 text-sm outline-none">
                        <option value="">Select supplier</option>
                        <option v-for="supplier in suppliers" :key="supplier.id" :value="Number(supplier.id)">
                            {{ supplier.name }}
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Description</label>
                    <textarea v-model="form.description" rows="3" class="w-full rounded-lg border px-3 py-2 text-sm outline-none"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Cost Price</label>
                        <input v-model="form.cost_price" type="number" min="0" step="0.01" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Selling Price</label>
                        <input v-model="form.selling_price" type="number" min="0" step="0.01" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Stock</label>
                        <input v-model="form.stock" type="number" min="0" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Reorder Level</label>
                        <input v-model="form.reorder_level" type="number" min="0" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">Status</label>
                    <select v-model="form.status" class="w-full rounded-lg border px-3 py-2 text-sm outline-none" required>
                        <option :value="true">Active</option>
                        <option :value="false">Inactive</option>
                    </select>
                </div>
            </template>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" @click="emit('close')" class="rounded-lg border px-4 py-2 text-sm">
                    Cancel
                </button>

                <button
                    type="submit"
                    :disabled="loading"
                    class="rounded-lg px-4 py-2 text-sm text-white disabled:opacity-60 dark:bg-[#FF8D01] dark:text-black"
                    :class="buttonClass"
                >
                    {{ loading ? 'Saving...' : submitLabel }}
                </button>
            </div>
        </form>
    </ProductModal>
</template>