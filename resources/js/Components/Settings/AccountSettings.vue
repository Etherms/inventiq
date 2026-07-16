<script setup>
import {
    computed,
    onBeforeUnmount,
    ref,
} from 'vue'

import { useForm } from '@inertiajs/vue3'

import SettingsRow from './SettingsRow.vue'
import SettingsSection from './SettingsSection.vue'

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },

    connections: {
        type: Array,
        default: () => [],
    },
})

const photoInput = ref(null)
const photoPreview = ref(null)

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    current_password: '',
    profile_photo: null,
    remove_profile_photo: false,
})

const emailChanged = computed(() => {
    return form.email.trim().toLowerCase()
        !== (props.user?.email ?? '').trim().toLowerCase()
})

const profilePhoto = computed(() => {
    if (form.remove_profile_photo) {
        return null
    }

    return (
        photoPreview.value
        || props.user?.profile_photo_url
        || null
    )
})

const hasExistingPhoto = computed(() => {
    return Boolean(props.user?.profile_photo_url)
})

const userInitials = computed(() => {
    const name = form.name.trim()

    if (!name) {
        return 'U'
    }

    return name
        .split(/\s+/)
        .slice(0, 2)
        .map((word) => word.charAt(0).toUpperCase())
        .join('')
})

function clearPreviewUrl() {
    if (!photoPreview.value) {
        return
    }

    URL.revokeObjectURL(photoPreview.value)
    photoPreview.value = null
}

function handleProfilePhoto(event) {
    const file = event.target.files?.[0]

    if (!file) {
        return
    }

    clearPreviewUrl()

    form.profile_photo = file
    form.remove_profile_photo = false
    photoPreview.value = URL.createObjectURL(file)
}

function clearSelectedPhoto() {
    form.profile_photo = null
    clearPreviewUrl()

    if (photoInput.value) {
        photoInput.value.value = ''
    }
}

function removeProfilePhoto() {
    clearSelectedPhoto()
    form.remove_profile_photo = true
}

function restoreProfilePhoto() {
    form.remove_profile_photo = false
}

function updateProfile() {
    form.post(
        `/settings/users/${props.user.id}/profile`,
        {
            preserveScroll: true,
            forceFormData: true,

            onSuccess: () => {
                form.current_password = ''
                form.profile_photo = null
                form.remove_profile_photo = false

                clearPreviewUrl()

                if (photoInput.value) {
                    photoInput.value.value = ''
                }
            },
        },
    )
}

onBeforeUnmount(() => {
    clearPreviewUrl()
})
</script>

<template>
    <div class="space-y-6">
        <SettingsSection
            title="Profile Information"
            description="Update the account name, email address, and profile picture."
        >
            <form
                novalidate
                @submit.prevent="updateProfile"
            >
                <div class="space-y-6">
                    <div>
                        <label
                            class="block text-sm font-medium text-slate-700 dark:text-white"
                        >
                            Profile picture
                        </label>

                        <div
                            class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center"
                        >
                            <img
                                v-if="profilePhoto"
                                :src="profilePhoto"
                                alt="Profile picture"
                                class="h-20 w-20 rounded-full border border-slate-200 object-cover"
                            />

                            <div
                                v-else
                                class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xl font-semibold text-slate-600"
                            >
                                {{ userInitials }}
                            </div>

                            <div>
                                <div class="flex flex-wrap gap-2">
                                    <label
                                        for="profile-photo"
                                        class="inline-flex cursor-pointer items-center rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:bg-[#FF8D01] dark:border-[#FF8D01] dark:text-black dark:hover:bg-[#d87804]"
                                    >
                                        Choose picture
                                    </label>

                                    <button
                                        v-if="form.profile_photo"
                                        type="button"
                                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                                        @click="clearSelectedPhoto"
                                    >
                                        Cancel selection
                                    </button>

                                    <button
                                        v-else-if="
                                            hasExistingPhoto
                                            && !form.remove_profile_photo
                                        "
                                        type="button"
                                        class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50 dark:hover:bg-[#1d2c45] cursor-pointer"
                                        @click="removeProfilePhoto"
                                    >
                                        Remove picture
                                    </button>

                                    <button
                                        v-else-if="form.remove_profile_photo"
                                        type="button"
                                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                                        @click="restoreProfilePhoto"
                                    >
                                        Undo removal
                                    </button>
                                </div>

                                <input
                                    id="profile-photo"
                                    ref="photoInput"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="sr-only"
                                    @change="handleProfilePhoto"
                                />

                                <p class="mt-2 text-xs text-slate-500 dark:text-[#e3e3e3]">
                                    JPG, PNG, or WebP. Maximum file size: 2MB.
                                </p>

                                <p
                                    v-if="form.remove_profile_photo"
                                    class="mt-2 text-sm text-amber-600"
                                >
                                    The current picture will be removed when
                                    you save.
                                </p>

                                <p
                                    v-if="form.errors.profile_photo"
                                    class="mt-2 text-sm text-red-600"
                                >
                                    {{ form.errors.profile_photo }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label
                                for="settings-name"
                                class="block text-sm font-medium text-slate-700 dark:text-white"
                            >
                                Name
                            </label>

                            <input
                                id="settings-name"
                                v-model="form.name"
                                type="text"
                                autocomplete="name"
                                :aria-invalid="Boolean(form.errors.name)"
                                class="mt-2 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200 dark:text-white"
                            />

                            <p
                                v-if="form.errors.name"
                                class="mt-2 text-sm text-red-600"
                            >
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div>
                            <label
                                for="settings-email"
                                class="block text-sm font-medium text-slate-700 dark:text-white"
                            >
                                Email address
                            </label>

                            <input
                                id="settings-email"
                                v-model="form.email"
                                type="email"
                                autocomplete="email"
                                :aria-invalid="Boolean(form.errors.email)"
                                class="mt-2 block w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200 dark:text-white"
                            />

                            <p
                                v-if="form.errors.email"
                                class="mt-2 text-sm text-red-600"
                            >
                                {{ form.errors.email }}
                            </p>
                        </div>
                    </div>

                    <div
                        v-if="emailChanged"
                        class="rounded-lg border border-amber-200 bg-amber-50 p-4 dark:bg-[#162236] dark:border-[#162236]"
                    >
                        <label
                            for="current-password"
                            class="block text-sm font-medium text-slate-800 dark:text-white"
                        >
                            Confirm your password
                        </label>

                        <p class="mt-1 text-sm text-slate-600 dark:text-[#e3e3e3]">
                            Password confirmation is required before changing
                            the email address.
                        </p>

                        <input
                            id="current-password"
                            v-model="form.current_password"
                            type="password"
                            autocomplete="current-password"
                            :aria-invalid="
                                Boolean(form.errors.current_password)
                            "
                            class="mt-3 block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200 sm:max-w-md"
                        />

                        <p
                            v-if="form.errors.current_password"
                            class="mt-2 text-sm text-red-600"
                        >
                            {{ form.errors.current_password }}
                        </p>
                    </div>

                    <p
                        v-if="form.errors.profile"
                        class="text-sm text-red-600"
                    >
                        {{ form.errors.profile }}
                    </p>
                </div>

                <div
                    class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:items-center sm:justify-end"
                >
                    <p
                        v-if="form.recentlySuccessful"
                        class="text-sm text-emerald-600"
                    >
                        Profile updated successfully.
                    </p>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            form.processing
                                ? 'Saving...'
                                : 'Save changes'
                        }}
                    </button>
                </div>
            </form>
        </SettingsSection>

        <SettingsSection
            title="Connections"
            description="Manage external applications and services connected to this account."
        >
            <div
                v-if="connections.length"
                class="divide-y divide-slate-200"
            >
                <SettingsRow
                    v-for="connection in connections"
                    :key="connection.id"
                    :title="connection.name"
                    :description="connection.description"
                >
                    <button
                        type="button"
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                    >
                        Manage
                    </button>
                </SettingsRow>
            </div>

            <div
                v-else
                class="rounded-lg border border-dashed border-slate-300 px-6 py-8 text-center"
            >
                <h3 class="text-sm font-medium text-slate-900 dark:text-white">
                    No connected services
                </h3>

                <p class="mt-1 text-sm text-slate-500 dark:text-[#e3e3e3]">
                    External Inventiq integrations will appear here.
                </p>
            </div>
        </SettingsSection>

        <SettingsSection
            title="Security"
            description="Protect this account and manage authenticated access."
        >
            <div class="divide-y divide-slate-200">
                <SettingsRow
                    title="Two-factor authentication"
                    description="Require an additional verification code when signing in."
                >
                    <span
                        class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-[#FF8D01] dark:border-[#FF8D01] dark:text-black dark:hover:bg-[#d87804"
                    >
                        Coming soon
                    </span>
                </SettingsRow>

                <SettingsRow
                    title="Session management"
                    description="Review and sign out devices currently accessing this account."
                >
                    <span
                        class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-[#FF8D01] dark:border-[#FF8D01] dark:text-black dark:hover:bg-[#d87804"
                    >
                        Coming soon
                    </span>
                </SettingsRow>

                <SettingsRow
                    title="API tokens"
                    description="Create secure tokens for external applications and integrations."
                >
                    <span
                        class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600 dark:bg-[#FF8D01] dark:border-[#FF8D01] dark:text-black dark:hover:bg-[#d87804 "
                    >
                        Coming soon
                    </span>
                </SettingsRow>
            </div>
        </SettingsSection>
    </div>
</template>