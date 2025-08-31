<script setup lang="ts">
    type FormData = {
        test: string
    }

    const props = defineProps<{
        formValue?: FormData | null
    }>()

    const formData = reactive<FormData>(
        props.formValue || {
            test: '',
        },
    )

    const emit = defineEmits<{
        (event: 'submit', value: FormData): void
    }>()

    const onSubmit = () => {
        emit('submit', formData)
    }

    watch(
        () => props.formValue,
        (newValue) => {
            if (newValue) {
                Object.assign(formData, newValue)
            } else {
                Object.assign(formData, {
                    test: '',
                })
            }
            console.log('form value has change', newValue)
        },
        { immediate: true },
    )
</script>
<template>
    <form @submit.prevent="onSubmit">
        <div>Input with v-model:</div>
        <input v-model="formData.test" type="text" />
        <div>Input with value and input</div>
        <input
            :value="formData.test"
            type="text"
            @input="formData.test = ($event.target as HTMLInputElement).value"
        />
        <div>Form data value: {{ formData.test }}</div>
        <button type="submit">Submit</button>
    </form>
</template>
