<script setup>
import { ref, onMounted } from 'vue'
import { Moon, Sun } from 'lucide-vue-next'

const isDark = ref(false)

function applyTheme() {
    document.documentElement.classList.toggle('dark', isDark.value)
    localStorage.setItem('theme', isDark.value ? 'dark' : 'light')
}

function toggleTheme() {
    isDark.value = !isDark.value
    applyTheme()
}

onMounted(() => {
    const savedTheme = localStorage.getItem('theme')

    isDark.value = savedTheme === 'dark'

    applyTheme()
})
</script>

<template>
    <button
        type="button"
        @click="toggleTheme"
        class="cursor-pointer rounded-lg p-2 transition"
        :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
    >
        <Sun
            v-if="isDark"
            class="h-5 w-5 text-yellow-500"
        />

        <Moon
            v-else
            class="h-5 w-5 text-gray-700"
        />
    </button>
</template>