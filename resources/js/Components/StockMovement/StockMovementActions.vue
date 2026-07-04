<script setup>
const emit = defineEmits(['export', 'import'])

function handleImport(event) {
    const file = event.target.files[0]

    emit('import', file)

    event.target.value = ''
}
</script>
<template>
    <div class="flex flex-wrap gap-2">
        <button
            type="button"
            class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-gray-800 dark:bg-[#243858] dark:hover:bg-[#2F4D78]"
            @click="$emit('export')"
        >
            Export CSV
        </button>

        <label
            class="cursor-pointer rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-[#323F45] dark:bg-[#171C26] dark:text-white dark:hover:bg-[#243858]"
        >
            Import CSV

            <input
                type="file"
                accept=".csv"
                class="hidden"
                @change="handleImport"
            />
        </label>
    </div>
</template>