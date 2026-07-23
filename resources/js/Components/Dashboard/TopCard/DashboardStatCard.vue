<script setup>
import { computed } from 'vue'
import {
    ArrowDownRight,
    ArrowUpRight,
    Minus,
} from 'lucide-vue-next'

const props = defineProps({
    name: {
        type: String,
        required: true,
    },

    icon: {
        type: [Object, Function],
        required: true,
    },

    iconClasses: {
        type: String,
        default:
            'bg-blue-50 text-grey-600 dark:bg-grey-950/40 dark:text-grey-400',
    },

    value: {
        type: Number,
        required: true,
    },

    percentage: {
        type: Number,
        default: 0,
    },

    dateRange: {
        type: String,
        required: true,
    },

    direction: {
        type: String,
        default: 'neutral',
        validator: (value) =>
            ['up', 'down', 'neutral'].includes(value),
    },

    valueType: {
        type: String,
        default: 'number',
        validator: (value) =>
            ['number', 'currency'].includes(value),
    },

    currency: {
        type: String,
        default: 'PHP',
    },

    locale: {
        type: String,
        default: 'en-PH',
    },

    inverseTrend: {
        type: Boolean,
        default: false,
    },
})

const formattedValue = computed(() => {
    if (props.valueType === 'currency') {
        return new Intl.NumberFormat(props.locale, {
            style: 'currency',
            currency: props.currency,
            maximumFractionDigits: 0,
        }).format(props.value)
    }

    return new Intl.NumberFormat(props.locale, {
        maximumFractionDigits: 0,
    }).format(props.value)
})

const formattedPercentage = computed(() => {
    return `${Math.abs(props.percentage).toFixed(1)}%`
})

const trendIsPositive = computed(() => {
    if (props.direction === 'neutral') {
        return null
    }

    const normallyPositive = props.direction === 'up'

    return props.inverseTrend
        ? !normallyPositive
        : normallyPositive
})

const trendClasses = computed(() => {
    if (trendIsPositive.value === null) {
        return 'text-gray-600 dark:text-gray-300'
    }

    return trendIsPositive.value
        ? 'text-emerald-600 dark:text-emerald-400'
        : 'text-red-600 dark:text-red-400'
})

const trendIcon = computed(() => {
    if (props.direction === 'up') {
        return ArrowUpRight
    }

    if (props.direction === 'down') {
        return ArrowDownRight
    }

    return Minus
})
</script>

<template>
    <article
        class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-800 dark:bg-gray-900"
    >
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex items-center gap-3">
                    <div
                        :class="iconClasses"
                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg"
                    >
                        <component
                            :is="icon"
                            class="h-4 w-4"
                            aria-hidden="true"
                        />
                    </div>

                    <p
                        class="truncate text-sm text-gray-900 dark:text-gray-400"
                    >
                        {{ name }}
                    </p>
                </div>

                <p
                    class="mt-4 text-[28px] font-semibold tracking-tight text-gray-900 dark:text-white"
                >
                    {{ formattedValue }}
                </p>
            </div>
        </div>

        <div
            class="mt-3 flex flex-wrap items-center gap-1"
        >
            <div
                :class="trendClasses"
                class="flex shrink-0 items-center gap-1 text-xs font-medium"
            >
                <component
                    :is="trendIcon"
                    class="h-3.5 w-3.5"
                    aria-hidden="true"
                />

                <span>{{ formattedPercentage }}</span>
            </div>

            <p class="text-xs text-gray-500 dark:text-gray-400">
                vs
                <span class="font-medium text-gray-500 dark:text-gray-400">
                    {{ dateRange }}
                </span>
            </p>
        </div>
    </article>
</template>