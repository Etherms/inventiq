<script setup>
import { Menu } from 'lucide-vue-next'
import { navigation } from '../../Config/navigation'
import SidebarItem from './SidebarItem.vue'

import logo from '../../../assets/images/inventiq_logo_white.png'

defineProps({
    collapsed: {
        type: Boolean,
        default: false,
    },
})

const emit = defineEmits(['toggle'])
</script>

<template>
    <aside
        :class="[
            'h-auto shrink-0 bg-black dark:bg-[#243858] flex flex-col transition-all duration-300',
            collapsed ? 'w-20' : 'w-58'
        ]"
    >
        <div class="h-16 px-4 flex items-center justify-center gap-2">
            <div
                v-if="!collapsed"
                class="flex items-center"
            >
                <img
                    :src="logo"
                    alt="Inventiq Logo"
                    class="h-15 w-auto"
                />
            </div>

            <button
                type="button"
                @click="emit('toggle')"
                class="rounded-lg p-2 transition hover:bg-[#1f1f1f] dark:hover:bg-[#000418] cursor-pointer"
            >
                <Menu class="h-5 w-5 text-white" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 px-3 py-4">
            <SidebarItem
                v-for="item in navigation"
                :key="item.label"
                :item="item"
                :collapsed="collapsed"
            />
        </nav>
    </aside>
</template>