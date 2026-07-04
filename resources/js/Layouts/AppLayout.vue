<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

import Sidebar from '../Components/Navigation/Sidebar.vue'
import Topbar from '../Components/Navigation/Topbar.vue'

defineProps({
    title: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: '',
    },
})

const page = usePage()
const user = computed(() => page.props.auth?.user ?? null)

const sidebarCollapsed = ref(false)

onMounted(() => {
    sidebarCollapsed.value = localStorage.getItem('sidebar-collapsed') === 'true'
})

watch(sidebarCollapsed, (value) => {
    localStorage.setItem('sidebar-collapsed', value)
})



function toggleSidebar() {
    sidebarCollapsed.value = !sidebarCollapsed.value
}
</script>

<template>
    <div class="flex min-h-screen bg-[#e2ecefa6] dark:bg-[#171C26] transition">
        <Sidebar
            :collapsed="sidebarCollapsed"
            @toggle="toggleSidebar"
        />

        <div class="flex min-w-0 flex-1 flex-col">
            <Topbar
                :user="user"
                :title="title"
                :description="description"
            />

            <main class="flex-1 overflow-y-auto p-6 pt-0 bg-[#EAF6FA]  dark:bg-[#171C26] transition">
                <slot />
            </main>
        </div>
    </div>
</template>