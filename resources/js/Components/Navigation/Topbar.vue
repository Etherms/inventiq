<script setup>
import MailButton from '../Notifications/MailButton.vue'
import NotificationBell from '../Notifications/NotificationBell.vue'
import Profile from '../Dropdowns/ProfileDropdown.vue'

defineProps({
    user: {
        type: Object,
        default: null,
    },
    title: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <header class="shrink-0 bg-[#EAF6FA] px-6 py-4 flex items-center justify-between gap-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                {{ title }}
            </h1>

            <p v-if="description" class="text-sm text-gray-500 mt-1">
                {{ description }}
            </p>
        </div>

        <div class="flex items-center gap-4">
            <MailButton />
            <NotificationBell />
            <Profile :user="user" />
        </div>
    </header>
</template>