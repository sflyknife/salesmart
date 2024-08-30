<script setup lang="ts">
    import { mdiLock } from '@mdi/js'
    import type { StaffProfileDataType } from '~/types/profile'
    import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

    const profile = defineProps<{
        user?: UserFragment | null
    }>()
    const userStore = useUserStore()
    const initialData = {
        firstName: '',
        lastName: '',
        phone: '',
        email: '',
        roleId: 0,
        enabled: true,
        password: '',
        confirmPassword: '',
    }

    const data = ref<
        StaffProfileDataType & {
            confirmPassword: string
        }
    >(initialData)

    const emit = defineEmits<{
        submit: [StaffProfileDataType]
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
                    firstName: user.firstName,
                    lastName: user.lastName,
                    phone: user.profile?.phone ?? '',
                    email: user.email,
                    enabled: !user.disabled,
                    password: '',
                    roleId: user.role.id,
                    confirmPassword: '',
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
            <template v-if="user?.id">
                <label class="label-primary">ID</label>
                <div class="label-primary">{{ user?.id }}</div>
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
            <label class="label-primary" for="role">Role</label>
            <ControlsRoleSelect
                v-if="user?.role.key !== 'admin'"
                v-model="data.roleId"
                staff-only
                class="rounded"
            />
            <ControlsInput
                v-else
                readonly
                :value="user?.role.title"
                class="rounded"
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
            <template v-if="userStore.user?.id !== user?.id">
                <label class="label-primary"
                    >Password{{ user?.id ? '' : '*' }}</label
                >
                <ControlsInput
                    id="password"
                    v-model="data.password"
                    type="password"
                    name="password"
                    class="rounded"
                    :placeholder="
                        user?.id ? 'Leave empty if unchanged' : 'Password'
                    "
                    :required="!user?.id"
                />
                <label class="label-primary"
                    >Confirm Password{{ user?.id ? '' : '*' }}</label
                >
                <ControlsInput
                    id="confirm-password"
                    v-model="data.confirmPassword"
                    type="password"
                    name="confirmPassword"
                    class="rounded"
                    :placeholder="
                        user?.id
                            ? 'Leave empty if unchanged'
                            : 'Confirm Password'
                    "
                    :required="!user?.id"
                />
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
            </template>
        </div>
    </form>
</template>
