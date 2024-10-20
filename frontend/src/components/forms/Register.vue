<script setup lang="ts">
    import { useRegisterMutation } from '~~/graphql/mutations/register.hook'

    const { fetching, executeMutation } = useRegisterMutation()
    const emit = defineEmits<{
        success: []
        failure: [errors: { [key: string]: string }]
    }>()

    const errors = ref<{
        [key: string]: string
    }>({})

    const messageStore = useMessageStore()

    const onSubmit = async (event: Event) => {
        const form = event.target as HTMLFormElement
        errors.value = {}
        if (!form.checkValidity()) {
            for (const key in form.elements) {
                const element = form.elements[key] as HTMLInputElement
                if (!element.checkValidity?.()) {
                    errors.value = {
                        ...errors.value,
                        [element.name]: element.validationMessage,
                    }
                }
            }
            return
        }
        if (form.password.value !== form.confirmPassword.value) {
            errors.value = {
                confirmPassword: 'Passwords do not match',
            }
            return
        }

        const result = await executeMutation({
            input: {
                firstName: form.firstName.value,
                lastName: form.lastName.value,
                email: form.email.value,
                password: form.password.value,
            },
        })
        if (result.data?.register) {
            messageStore.fireToastMessage({
                message: 'Registration successful',
                type: 'success',
            })
            emit('success')
            navigateTo('/login')
        } else if ('error' in result) {
            const { message, fields } = getErrorMessage(result)
            errors.value = fields
                ? {
                      ...errors.value,
                      ...fields,
                  }
                : {
                      ...errors.value,
                      message,
                  }
            emit('failure', errors.value)
            messageStore.fireToastMessage({
                message: message || 'Registration failed',
                type: 'error',
            })
        }
    }
    const onKeyup = (event: KeyboardEvent) => {
        const element = event.target as HTMLInputElement
        if (Object.keys(errors.value).length === 0) {
            return
        }
        if (element.checkValidity()) {
            errors.value = {
                ...errors.value,
                [element.name]: '',
            }
        }
    }
</script>
<template>
    <form novalidate @submit.prevent="onSubmit" @keyup="onKeyup">
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="first-name">First Name</label>
            <ControlsInput
                id="first-name"
                type="text"
                name="firstName"
                required
                class="rounded"
                :error="errors.firstName"
            />
            <div
                v-if="errors.firstName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.firstName }}
            </div>
        </div>
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="last-name">Last Name</label>
            <ControlsInput
                id="last-name"
                type="text"
                name="lastName"
                required
                class="rounded"
                :error="errors.lastName"
            />
            <div
                v-if="errors.lastName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.lastName }}
            </div>
        </div>

        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="email">Email</label>
            <ControlsInput
                id="email"
                type="email"
                name="email"
                required
                class="rounded"
                :error="errors.email"
            />
            <div
                v-if="errors.email"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.email }}
            </div>
        </div>
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="password">Password</label>
            <ControlsInput
                id="password"
                type="password"
                required
                class="rounded"
                autocomplete="new-password"
                name="password"
                :error="errors.password"
            />
            <div
                v-if="errors.password"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.password }}
            </div>
        </div>
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="password">Confirm Password</label>
            <ControlsInput
                id="confirm-password"
                type="password"
                name="confirmPassword"
                class="rounded"
                autocomplete="new-password"
                required
                :error="errors.confirmPassword"
            />
            <div
                v-if="errors.confirmPassword"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.confirmPassword }}
            </div>
        </div>
        <div v-if="errors.message" class="label-error text-sm text-right mb-2">
            {{ errors.message }}
        </div>
        <ButtonsBase type="submit" :loading="fetching" class="mb-2">
            Register
        </ButtonsBase>
        <p class="mb-2 text-right text-sm">
            Already have an account? Click here to
            <NuxtLink to="/login" class="link-primary">Login</NuxtLink>.
        </p>
    </form>
</template>
