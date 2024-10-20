<script setup lang="ts">
    import { mdiLock, mdiShieldCheck } from '@mdi/js'
    import type { CustomerProfileDataType } from '~/types/profile'
    import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

    const profile = defineProps<{
        user?: UserFragment | null
    }>()
    const initialData = {
        id: 0,
        firstName: '',
        lastName: '',
        phone: '',
        email: '',
        enabled: true,
        password: '',
        confirmPassword: '',
        emailVerified: false,
    }

    const data = ref<
        CustomerProfileDataType & {
            confirmPassword: string
        }
    >(initialData)

    const emit = defineEmits<{
        submit: [CustomerProfileDataType]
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
            if (user) {
                data.value = {
                    id: user.id,
                    firstName: user.firstName,
                    lastName: user.lastName,
                    phone: user.profile?.phone ?? '',
                    email: user.email,
                    enabled: !user.disabled,
                    password: '',
                    confirmPassword: '',
                    emailVerified: !!user.emailVerifiedAt,
                }
            } else {
                data.value = { ...initialData }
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
            <template v-if="data.id">
                <label class="label-primary">ID</label>
                <div class="label-primary">{{ data.id }}</div>
            </template>
            <label class="label-primary" for="first-name">First Name*</label>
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
                placeholder="Eg. John"
            />
            <div
                v-if="errors.firstName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.firstName }}
            </div>
            <label class="label-primary" for="last-name">Last Name*</label>
            <ControlsInput
                id="last-name"
                v-model="data.lastName"
                type="text"
                name="lastName"
                required
                class="rounded"
                :error="errors.lastName"
                placeholder="Eg. Doe"
            />
            <div
                v-if="errors.lastName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.lastName }}
            </div>
            <label class="label-primary" for="email">Email*</label>
            <ControlsInput
                id="email"
                v-model="data.email"
                type="text"
                name="email"
                required
                class="rounded"
                :error="errors.email"
                placeholder="Eg. user@example.com"
            />
            <label class="label-primary" for="phone">Phone</label>
            <ControlsInput
                id="phone"
                v-model="data.phone"
                type="tel"
                name="phone"
                class="rounded"
                :error="errors.phone"
                placeholder="Eg. 022 123 321"
            />
            <div
                v-if="errors.phone"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.phone }}
            </div>
            <label class="label-primary"
                >Password{{ data.id ? '' : '*' }}</label
            >
            <ControlsInput
                id="password"
                v-model="data.password"
                type="password"
                name="password"
                class="rounded"
                :placeholder="data.id ? 'Leave empty if unchanged' : 'Password'"
                :required="!data.id"
            />
            <label class="label-primary"
                >Confirm Password{{ data.id ? '' : '*' }}</label
            >
            <ControlsInput
                id="confirm-password"
                v-model="data.confirmPassword"
                type="password"
                name="confirmPassword"
                class="rounded"
                :placeholder="
                    data.id ? 'Leave empty if unchanged' : 'Confirm Password'
                "
                :required="!data.id"
            />
            <label class="label-primary">Email verified</label>
            <div class="flex items-center">
                <ButtonsToggle
                    v-model="data.emailVerified"
                    :variant="data.emailVerified ? 'primary' : 'error'"
                    :icon-on="mdiShieldCheck"
                    rounded
                />
                <span
                    class="ml-2"
                    :class="{
                        'label-primary': data.emailVerified,
                        'label-error': !data.emailVerified,
                    }"
                >
                    {{ data.emailVerified ? 'Verified' : 'Not Verified' }}
                </span>
            </div>
            <label class="label-primary">Status</label>
            <div class="flex items-center">
                <ButtonsToggle
                    v-model="data.enabled"
                    :variant="data.enabled ? 'primary' : 'error'"
                    :icon-off="mdiLock"
                    rounded
                />
                <span
                    class="ml-2"
                    :class="{
                        'label-primary': data.enabled,
                        'label-error': !data.enabled,
                    }"
                >
                    {{ data.enabled ? 'Normal' : 'Locked' }}
                </span>
            </div>
        </div>
    </form>
</template>
