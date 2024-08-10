<script setup lang="ts">
    defineProps<{
        error?: string | boolean
        variant?: 'primary' | 'secondary'
    }>()
    const modelValue = defineModel<string>()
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
