<script setup lang="ts">
    defineProps<{
        profile: {
            firstName: string
            lastName: string
            phone: string
        }
    }>()
    const errors = shallowRef<{
        [key: string]: string
    }>({})
    const onSubmit = () => {}
</script>
<template>
    <form name="profile" @submit.prevent="onSubmit">
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="first-name">First Name</label>
            <ControlsInput
                id="first-name"
                type="text"
                name="firstName"
                required
                class="rounded"
                :error="errors.firstName"
                :value="profile.firstName"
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
                :value="profile.lastName"
            />
            <div
                v-if="errors.lastName"
                class="label-error text-sm text-right col-span-2"
            >
                {{ errors.lastName }}
            </div>
        </div>
        <!-- Phone number -->
        <div class="grid grid-cols-[1fr,3fr] gap-x-4 gap-y-1 mb-4 items-center">
            <label class="label-primary" for="phone">Phone</label>
            <ControlsInput
                id="phone"
                type="tel"
                name="phone"
                required
                class="rounded"
                :error="errors.phone"
                :value="profile.phone"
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
