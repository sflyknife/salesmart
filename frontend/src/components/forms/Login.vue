<script setup lang="ts">
    import { useLoginMutation } from '~~/graphql/mutations/login.hook'
    const messageStore = useMessageStore()

    const emit = defineEmits<{
        success: [
            {
                id: number
                email: string
                firstName: string
                lastName: string
            },
        ]
        failure: []
    }>()

    const formData = reactive({
        email: '',
        password: '',
    })

    const { executeMutation, fetching } = useLoginMutation()

    const errors = shallowRef<
        {
            [key in keyof typeof formData]?: string
        } & { message?: string }
    >({})

    const onSubmit = async (event: Event) => {
        event.preventDefault()
        const form = event.target as HTMLFormElement
        errors.value = {}
        if (!form.checkValidity()) {
            for (const key in form.elements) {
                const element = form.elements[key] as HTMLInputElement
                if (!element.checkValidity()) {
                    errors.value = {
                        ...errors.value,
                        [element.name]: element.validationMessage,
                    }
                }
            }

            return
        }
        const result = await executeMutation({
            input: formData,
        })

        if (result.data?.login) {
            const { accessToken, refreshToken, user } = result.data.login
            writeAccessToken(accessToken)
            writeRefreshToken(refreshToken)
            messageStore.fireToastMessage({
                message: `Welcome back ${user.firstName}!`,
                type: 'success',
            })
            emit('success', user)
        } else {
            const error = getErrorMessage(result)
            messageStore.fireToastMessage({
                message: error.message || 'Login failed',
                type: 'error',
            })
            emit('failure')
        }
    }
</script>
<template>
    <form @submit.prevent="onSubmit">
        <div class="grid grid-cols-[1fr,4fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="email">Email</label>
            <ControlsInput
                id="email"
                v-model="formData.email"
                placeholder="email@exmple.com"
                autocomplete="current-email"
                name="email"
                :error="errors.email"
                required
                class="rounded"
            />
            <div
                v-if="errors.email"
                class="col-span-2 label-error text-right text-sm"
            >
                {{ errors.email }}
            </div>
        </div>
        <div class="grid grid-cols-[1fr,4fr] gap-x-4 gap-y-1 mb-2 items-center">
            <label class="label-primary" for="password">Password</label>
            <ControlsInput
                id="password"
                v-model="formData.password"
                type="password"
                name="password"
                placeholder="******"
                autocomplete="current-password"
                :error="errors.password"
                required
                class="rounded"
            />
            <div
                v-if="errors.email"
                class="col-span-2 label-error text-right text-sm"
            >
                {{ errors.email }}
            </div>
        </div>
        <p class="mb-2 text-right">
            <a href="#" class="link-primary">Forgot Password?</a>
        </p>
        <p v-if="errors.message" class="label-error text-sm mb-2 text-right">
            {{ errors.message }}
        </p>
        <div v-if="errors.message" class="mb-2 text-sm label-error text-right">
            {{ errors.message }}
        </div>
        <ButtonsBase type="submit" :loading="fetching" class="mb-2"
            >Login</ButtonsBase
        >
        <p class="text-sm text-right">
            New to Sale Smart?
            <NuxtLink to="/register" class="link-primary">Register</NuxtLink>
            Now!
        </p>
    </form>
</template>
