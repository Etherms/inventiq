<script setup>
const props = defineProps({
    modelValue: {
        type: Boolean,
        required: true,
    },

    disabled: {
        type: Boolean,
        default: false,
    },

    label: {
        type: String,
        required: true,
    },
})

const emit = defineEmits(['update:modelValue'])

function toggle() {
    if (props.disabled) {
        return
    }

    emit('update:modelValue', !props.modelValue)
}
</script>

<template>
    <button
        type="button"
        role="switch"
        :aria-label="label"
        :aria-checked="modelValue"
        :disabled="disabled"
        :class="[
            'relative inline-flex h-6 w-11 shrink-0 rounded-full transition-colors duration-200',
            'focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2',
            'disabled:cursor-not-allowed disabled:opacity-50',
            modelValue ? 'bg-slate-900' : 'bg-slate-300',
        ]"
        @click="toggle"
    >
        <span
            aria-hidden="true"
            :class="[
                'pointer-events-none inline-block h-5 w-5 translate-y-0.5 rounded-full bg-white shadow transition-transform duration-200',
                modelValue
                    ? 'translate-x-5'
                    : 'translate-x-0.5',
            ]"
        />
    </button>
</template>