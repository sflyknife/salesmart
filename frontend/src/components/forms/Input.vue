<script setup lang="ts">
    const props = defineProps<{
        error?: string | boolean
        variant?: 'primary' | 'secondary'
        value?: string
    }>()
    const modelValue = defineModel<string>()

    if (props.value) {
        modelValue.value = props.value
    }
</script>
<template>
    <input
        v-model="modelValue"
        :class="
            error
                ? 'input-error'
                : variant === 'secondary'
                  ? 'input-secondary'
                  : 'input-primary'
        "
    />
</template>
