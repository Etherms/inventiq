<script setup>
import { ref, onMounted, onUnmounted } from 'vue'
import { Bell } from 'lucide-vue-next'

const notifications = ref([])
const open = ref(false)

function addNotification(event) {
    notifications.value.unshift({
        id: Date.now(),
        message: event.message,
        movement: event.movement,
        read: false,
        created_at: new Date().toLocaleString(),
    })
}

const unreadCount = ref(0)

function markAllAsRead() {
    notifications.value = notifications.value.map((notification) => ({
        ...notification,
        read: true,
    }))

    unreadCount.value = 0
}

function toggleDropdown() {
    open.value = !open.value

    if (open.value) {
        markAllAsRead()
    }
}

onMounted(() => {
    window.Echo.channel('inventory')
        .listen('.stock.movement.created', (event) => {
            addNotification(event)

            unreadCount.value = notifications.value.filter(
                notification => !notification.read
            ).length
        })
})

onUnmounted(() => {
    window.Echo.leave('inventory')
})
</script>

<template>
    <div class="relative">
        <button
            type="button"
            @click="toggleDropdown"
            class="relative rounded-full p-2 hover:bg-gray-100 dark:hover:bg-[#243858] transition"
        >
            <Bell class="h-5 w-5 text-gray-700 dark:text-white" />

            <span
                v-if="unreadCount > 0"
                class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-xs font-bold text-white"
            >
                {{ unreadCount }}
            </span>
        </button>

        <div
            v-if="open"
            class="absolute right-0 z-50 mt-3 w-80 rounded-xl border bg-white shadow-lg dark:border-gray-700 dark:bg-[#171C26]"
        >
            <div class="border-b px-4 py-3 dark:border-gray-700">
                <h3 class="text-sm font-semibold text-gray-800 dark:text-white">
                    Notifications
                </h3>
            </div>

            <div class="max-h-80 overflow-y-auto">
                <div
                    v-if="notifications.length === 0"
                    class="px-4 py-6 text-center text-sm text-gray-500"
                >
                    No notifications yet.
                </div>

                <div
                    v-for="notification in notifications"
                    :key="notification.id"
                    class="border-b px-4 py-3 last:border-b-0 dark:border-gray-700"
                >
                    <p class="text-sm text-gray-800 dark:text-white">
                        {{ notification.message }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        {{ notification.created_at }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>