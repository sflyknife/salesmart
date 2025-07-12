<script setup lang="ts">
    const money = defineModel<number | null>()

    const state = ref<string>(
        typeof money.value === 'number' ? (money.value / 100).toFixed(2) : '',
    )
    const onBlur = () => {
        if (state.value) {
            const arr = state.value.split('.')
            if (arr[1]) {
                arr[1] = arr[1].substring(0, 2)
            }
            money.value = Math.floor(parseFloat(arr.join('.')) * 100)
            state.value = (money.value / 100).toFixed(2)
        } else {
            money.value = undefined
        }
    }

    const onKeydown = (e: KeyboardEvent) => {
        const key = e.key
        if (key === 'Backspace' || key === 'Delete') {
            return
        }
        if (key === '.') {
            if (state.value.includes('.')) {
                e.preventDefault()
            }
            return
        }
        if (key.charAt(0) < '0' || key.charAt(0) > '9') {
            e.preventDefault()
        }
    }

    watch(
        () => money.value,
        (value) => {
            if (typeof value === 'number') {
                state.value = (value / 100).toFixed(2)
            } else {
                state.value = ''
            }
        },
    )
</script>
<template>
    <ControlsInput v-model="state" @blur="onBlur" @keydown="onKeydown" />
</template>
