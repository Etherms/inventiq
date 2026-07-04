<script setup>
import { ref } from 'vue'
import axios from 'axios'
import CategoryModal from './CategoryModal.vue'

defineProps({
    show: Boolean,
})

const emit = defineEmits(['close', 'created'])

const form = ref({
    name: '',
    description: '',
})

const loading = ref(false)
const error = ref('')

async function submit() {
    loading.value = true
    error.value = ''

    try {
        const res = await axios.post('api/categories', form.value)

        emit('created', res.data.data)
        emit('close')

        form.value = {
            name: '',
            description: '',
        }
    } catch (e) {
        error.value = e.response?.data?.message || 'Failed to create category.'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <CategoryModal
        :show="show"
        title="Create Category"
        @close="emit('close')"
    >
        <form @submit.prevent="submit" class="space-y-4">
            <p v-if="error" class="text-sm text-red-600">
                {{ error }}
            </p>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">
                    Name
                </label>
                <input
                    v-model="form.name"
                    type="text"
                    class="w-full rounded-lg border px-3 py-2 text-sm outline-none dark:text-white"
                    required
                >
            </div>

            <div>
                <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-white">
                    Description
                </label>
                <textarea
                    v-model="form.description"
                    class="w-full rounded-lg border px-3 py-2 text-sm outline-none dark:text-white"
                    rows="3"
                ></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button
                    type="button"
                    @click="emit('close')"
                    class="rounded-lg border px-4 py-2 text-sm dark:text-white cursor-pointer"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="rounded-lg bg-gray-900 px-4 py-2 text-sm text-white dark:text-black dark:bg-[#FF8D01] cursor-pointer"
                    :disabled="loading"
                >
                    {{ loading ? 'Saving...' : 'Create' }}
                </button>
            </div>
        </form>
    </CategoryModal>
</template>