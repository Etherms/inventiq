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

    if (savedTheme) {
        isDark.value = savedTheme === 'dark'
    } else {
        isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches
    }

    applyTheme()
})
</script>

<template>
    <button
        @click="toggleTheme"
        class="rounded-lg p-2 transition cursor-pointer"
    >
        <Sun
            v-if="isDark"
            class="h-5 w-5 text-yellow-500"
        />
        <Moon
            v-else
            class="h-5 w-5 text-gray-700 dark:text-black"
        />
    </button>
</template>