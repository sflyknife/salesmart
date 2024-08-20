<script setup lang="ts">
    const emit = defineEmits<{
        submit: [{ currentPassword: string; newPassword: string }]
    }>()

    const onSubmit = (e: Event) => {
        e.preventDefault()
        const form = e.target as HTMLFormElement
        const formData = new FormData(form)
        const currentPassword = formData.get('password') as string
        const newPassword = formData.get('new_password') as string
        emit('submit', { currentPassword, newPassword })
    }
</script>
<template>
    <form class="form-field gap-2" @submit.prevent="onSubmit">
        <label for="password" class="label-primary">Current Password</label>
        <ControlsInput
            id="password"
            type="password"
            name="password"
            class="rounded"
            placeholder="Enter your password"
            required
        />
        <label for="new_password" class="label-primary">New Password</label>
        <ControlsInput
            id="new_password"
            type="password"
            name="new_password"
            class="rounded"
            placeholder="Enter your new password"
            required
        />
        <label for="confirm_password" class="label-primary"
            >Confirm Password</label
        >
        <ControlsInput
            id="confirm_password"
            type="password"
            name="confirm_password"
            class="rounded"
            placeholder="Confirm your new password"
            required
        />
    </form>
</template>
