<script setup>
import { computed, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import {
    Settings,
    Palette,
    LogOut,
    ChevronDown,
} from 'lucide-vue-next'

const props = defineProps({
    user: {
        type: Object,
        default: null,
    },
})

const open = ref(false)

const displayUser = computed(() => {
    return props.user ?? {
        name: 'Inventiq User',
        email: '',
        profile_photo_url: null,
    }
})

const initials = computed(() => {
    return displayUser.value.name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((word) => word.charAt(0))
        .join('')
        .toUpperCase()
})

const profilePhoto = computed(() => {
    return displayUser.value.profile_photo_url || null
})

function logout() {
    router.post('/logout')
}
</script>

<template>
    <div class="relative">
        <button
            type="button"
            class="flex cursor-pointer items-center gap-2 rounded-lg p-1.5 hover:bg-gray-100 dark:hover:bg-[#243858]"
            @click="open = !open"
        >
            <div
                class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-900 text-sm font-semibold text-white"
            >
                <img
                    v-if="profilePhoto"
                    :src="profilePhoto"
                    :alt="`${displayUser.name} profile picture`"
                    class="h-full w-full object-cover"
                />

                <span v-else>
                    {{ initials }}
                </span>
            </div>

            <ChevronDown class="h-4 w-4 text-gray-500" />
        </button>

        <div
            v-if="open"
            class="absolute right-0 z-50 mt-2 w-56 rounded-lg border bg-white py-2 shadow-lg dark:bg-[#243858]"
        >
            <div class="border-b px-4 py-3">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-900 text-sm font-semibold text-white"
                    >
                        <img
                            v-if="profilePhoto"
                            :src="profilePhoto"
                            :alt="`${displayUser.name} profile picture`"
                            class="h-full w-full object-cover"
                        />

                        <span v-else>
                            {{ initials }}
                        </span>
                    </div>

                    <div class="min-w-0">
                        <p
                            class="truncate text-sm font-semibold text-gray-900 dark:text-white"
                        >
                            {{ displayUser.name }}
                        </p>

                        <p
                            class="truncate text-xs text-gray-500 dark:text-gray-300"
                        >
                            {{ displayUser.email }}
                        </p>
                    </div>
                </div>
            </div>

            <Link
                href="/settings"
                class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-[#121d30]"
            >
                <Settings class="h-4 w-4" />
                Settings
            </Link>

            <Link
                href="/theme"
                class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-white dark:hover:bg-[#121d30]"
            >
                <Palette class="h-4 w-4" />
                Theme
            </Link>

            <button
                type="button"
                class="flex w-full items-center gap-3 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:text-[#d83c3c] dark:hover:bg-[#121d30]"
                @click="logout"
            >
                <LogOut class="h-4 w-4" />
                Logout
            </button>
        </div>
    </div>
</template>