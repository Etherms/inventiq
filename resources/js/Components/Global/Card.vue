<script setup>
defineProps({
    label: String,
    value: {
        type: [String, Number],
        default: 0,
    },
    description: {
        type: String,
        default: '',
    },
    icon: {
        type: [Object, Function],
        default: null,
    },
    active: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <button
        type="button"
        class="block w-full rounded-xl border border-gray-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-[#323F45] dark:bg-[linear-gradient(125deg,_rgba(42,123,155,1)_0%,_rgba(20,42,60,1)_50%,_rgba(23,28,38,1)_100%)]"
        :class="active ? 'ring-2 ring-gray-900 dark:ring-[#EAF6FA]' : ''"
    >
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-300">
                    {{ label }}
                </p>

                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                    {{ value }}
                </p>

                <p
                    v-if="description"
                    class="mt-1 text-xs text-gray-500 dark:text-gray-300"
                >
                    {{ description }}
                </p>
            </div>

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-white">
                <component
                    v-if="icon"
                    :is="icon"
                    class="h-5 w-5"
                />
            </div>
        </div>
    </button>
</template>