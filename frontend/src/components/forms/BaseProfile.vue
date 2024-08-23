<script setup lang="ts">
    import type { BaseProfileDataType } from '~/types/profile'
    import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

    const profile = defineProps<{
        user: UserFragment
    }>()

    const data = ref<BaseProfileDataType>({
        firstName: '',
        lastName: '',
        phone: '',
        email: '',
    })

    const emit = defineEmits<{
        submit: [BaseProfileDataType]
    }>()

    const errors = shallowRef<{
        [key: string]: string
    }>({})
    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
        if (!form.checkValidity()) {
            form.reportValidity()
            return
        }
        emit('submit', data.value)
    }

    watch(
        () => profile.user,
        (user) => {
            data.value = {
                firstName: user.firstName,
                lastName: user.lastName,
                phone: user.profile?.phone ?? '',
                email: user.email,
            }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <form name="profile" @submit.prevent="onSubmit">
        <div class="form-field gap-2">
            <label class="label-primary" for="first-name">First Name</label>
            <div
                v-if="errors.email"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.email }}
            </div>
            <ControlsInput
                id="first-name"
                v-model="data.firstName"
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
            <label class="label-primary" for="last-name">Last Name</label>
            <ControlsInput
                id="last-name"
                v-model="data.lastName"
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
            <label class="label-primary" for="email">Email</label>
            <ControlsInput
                id="email"
                readonly
                type="text"
                name="email"
                required
                class="rounded"
                :value="data.email"
                :error="errors.email"
            />
            <label class="label-primary" for="phone">Phone</label>
            <ControlsInput
                id="phone"
                v-model="data.phone"
                type="tel"
                name="phone"
                required
                class="rounded"
                :error="errors.phone"
            />
            <div
                v-if="errors.phone"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.phone }}
            </div>
        </div>
    </form>
</template>
