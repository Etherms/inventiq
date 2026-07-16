<script setup>
defineProps({
    category: {
        type: Object,
        required: true,
    },
})
</script>

<template>
    <section
        class="rounded-xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm dark:bg-[#243858] dark:border-[#243858]"
    >
        <div
            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-900"
        >
            <svg
                class="h-6 w-6 text-slate-500 dark:text-[white]"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                aria-hidden="true"
            >
                <circle
                    cx="12"
                    cy="12"
                    r="9"
                />

                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 7v5l3 2"
                />
            </svg>
        </div>

        <h2 class="mt-4 text-base font-semibold text-slate-900 dark:text-white">
            {{ category.label }}
        </h2>

        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500 dark:text-[#d4d4d4]">
            {{ category.description }}
        </p>

        <span
            class="mt-5 inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-[#FF8D01] dark:text-[#000000]"
        >
            Planned feature
        </span>
    </section>
</template>