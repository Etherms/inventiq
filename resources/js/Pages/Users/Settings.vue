<script setup>
import { computed, ref } from 'vue'

import AppLayout from '@/Layouts/AppLayout.vue'

import AccountSettings from '@/Components/Settings/AccountSettings.vue'
import ComingSoonSettings from '@/Components/Settings/ComingSoonSettings.vue'
import NotificationSettings from '@/Components/Settings/NotificationSettings.vue'
import SettingCategory from '@/Components/Settings/SettingCategory.vue'

import {
    getSettingsCategory,
    settingsCategory,
} from '@/Components/Settings/setting-category'

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },

    notificationPreferences: {
        type: Object,
        default: () => ({
            low_stock_alerts: true,
            email_notifications: true,
            desktop_notifications: true,
        }),
    },

    connections: {
        type: Array,
        default: () => [],
    },
})

const activeCategory = ref('account')

const selectedCategory = computed(() => {
    return (
        getSettingsCategory(activeCategory.value)
        ?? settingsCategory[0]
    )
})
</script>

<template>
    <AppLayout
        title="Settings"
        description="Manage your account settings and preferences"
    >
        <div class="mx-auto max-w-5xl">
            <SettingCategory
                v-model:active-category="activeCategory"
                class="mb-6"
            />

            <AccountSettings
                v-if="activeCategory === 'account'"
                :user="props.user"
                :connections="props.connections"
            />

            <NotificationSettings
                v-else-if="activeCategory === 'notification'"
                :user-id="props.user.id"
                :preferences="props.notificationPreferences"
            />

            <ComingSoonSettings
                v-else
                :category="selectedCategory"
            />
        </div>
    </AppLayout>
</template>