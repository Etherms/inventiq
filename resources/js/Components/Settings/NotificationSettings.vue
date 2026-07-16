<script setup>
import { useForm } from '@inertiajs/vue3'

import SettingsRow from './SettingsRow.vue'
import SettingsSection from './SettingsSection.vue'
import SettingsToggle from './SettingsToggle.vue'

const props = defineProps({
    userId: {
        type: [Number, String],
        required: true,
    },

    preferences: {
        type: Object,
        default: () => ({
            low_stock_alerts: true,
            email_notifications: true,
            desktop_notifications: true,
        }),
    },
})

const form = useForm({
    low_stock_alerts:
        props.preferences?.low_stock_alerts ?? true,

    email_notifications:
        props.preferences?.email_notifications ?? true,

    desktop_notifications:
        props.preferences?.desktop_notifications ?? true,
})

function updateNotificationPreferences() {
    form.patch(
        `/settings/users/${props.userId}/notifications`,
        {
            preserveScroll: true,
        },
    )
}
</script>

<template>
    <SettingsSection
        title="Notification Preferences"
        description="Choose which inventory and account notifications this user receives."
    >
        <form @submit.prevent="updateNotificationPreferences">
            <div class="divide-y divide-slate-200">
                <SettingsRow
                    title="Low stock alerts"
                    description="Notify the user when an inventory item reaches its configured low-stock threshold."
                >
                    <SettingsToggle
                        v-model="form.low_stock_alerts"
                        label="Low stock alerts"
                    />
                </SettingsRow>

                <SettingsRow
                    title="Email notifications"
                    description="Send important inventory and account activity to the user's email address."
                >
                    <SettingsToggle
                        v-model="form.email_notifications"
                        label="Email notifications"
                    />
                </SettingsRow>

                <SettingsRow
                    title="Desktop notifications"
                    description="Show browser notifications while the user is working in Inventiq."
                >
                    <SettingsToggle
                        v-model="form.desktop_notifications"
                        label="Desktop notifications"
                    />
                </SettingsRow>
            </div>

            <div
                class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-end"
            >
                <p
                    v-if="form.recentlySuccessful"
                    class="text-sm text-emerald-600"
                >
                    Notification preferences saved.
                </p>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{
                        form.processing
                            ? 'Saving...'
                            : 'Save preferences'
                    }}
                </button>
            </div>
        </form>
    </SettingsSection>
</template>