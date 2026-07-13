<script setup>
import { settingsCategory } from './setting-category';

defineProps({
    activeCategory: {
        type: String,
        required: true,
    },
})

const emit = defineEmits(["update:activeCateogry"]);
function selectCategory(categoryId){
    emit("update:activeCategory", categoryId);
}
</script>

<template>
    <nav
        class="flex flex-wrap gap-2"
        aria-label="Settings categories"
    >
        <button
            v-for="category in settingsCategory"
            :key="category.id"
            type="button"
            :aria-pressed="activeCategory === category.id"
            :class="[
                'rounded-full px-4 py-2 text-sm font-medium transition-colors duration-200',
                activeCategory === category.id
                    ? 'bg-slate-900 text-white shadow-sm'
                    : 'bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-900'
            ]"
            @click="selectCategory(category.id)"
            >
            {{ category.label }}
        </button>

    </nav>
</template>