<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
    collapsed: {
        type: Boolean,
        default: false,
    },
})

const isActive = computed(() => {
    return page.url === props.item.href
})
</script>

<template>
    <Link
        :href="item.href"
        :title="collapsed ? item.label : ''"
        :class="[
            'flex items-center rounded-lg px-3 py-2.5 text-sm font-medium transition',
            collapsed ? 'justify-center' : '',
            isActive
                ? 'bg-[#EAF6FA] text-[#243858] dark:bg-[#EAF6FA] dark:text-[#243858]'
                : 'text-white dark:text-[#d5d5d5] hover:bg-[#353535] dark:hover:bg-[#30486d]'
        ]"
    >
        <component :is="item.icon" class="h-5 w-5 shrink-0" />

        <span v-if="!collapsed" class="ml-3">
            {{ item.label }}
        </span>
    </Link>
</template>