<script setup>
import { ref } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue';
import SettingCategory from '@/Components/Settings/SettingCategory.vue';

const activeCategory = ref("account");
</script>

<template>
    <AppLayout
        title="Settings"
        description="Manage your account settings and preferences"
    >
        <SettingCategory
            v-model:active-category="activeCategory"/>

                <div class="rounded-xl border border-slate-200 bg-white p-6" >
            <div v-if="activeCategory === 'account'">
                <h2 class="text-lg font-semibold text-slate-900">
                    Account Settings
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Manage your personal account information.
                </p>
            </div>

            <div v-else class="py-10 text-center">
                <h2 class="font-medium text-slate-800">
                    This section is not available yet.
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    The {{ activeCategory }} settings will be added soon.
                </p>
            </div>
        </div>
    </AppLayout>
</template>