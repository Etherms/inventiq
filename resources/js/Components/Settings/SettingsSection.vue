<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },

    description: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section
        class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:bg-[#243858] dark:border-[#243858]"
    >
        <header class="border-b border-slate-200 px-6 py-5">
            <h2 class="text-base font-semibold text-slate-900 dark:text-white">
                {{ title }}
            </h2>

            <p
                v-if="description"
                class="mt-1 text-sm leading-6 text-slate-500 dark:text-[#d3d3d3]"
            >
                {{ description }}
            </p>
        </header>

        <div class="p-6">
            <slot />
        </div>

        <footer
            v-if="$slots.footer"
            class="border-t border-slate-200 bg-slate-50 px-6 py-4"
        >
            <slot name="footer" />
        </footer>
    </section>
</template>