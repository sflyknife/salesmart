<script setup lang="ts">
    const userStore = useUserStore()
</script>
<template>
    <div v-if="userStore.user" class="grid grid-cols-2 gap-8">
        <div>
            <div class="pane-secondary aspect-square rounded-lg max-w-96"></div>
            <div class="mb-2">
                <input type="file" class="mt-4" />
            </div>
            <div>
                <ButtonsBaseButton size="sm">Upload Photo</ButtonsBaseButton>
            </div>
        </div>
        <div>
            <div class="font-medium text-2xl mb-8">Edit My Profile</div>
            <FormsBaseProfile
                id="profile-form"
                :profile="{
                    firstName: userStore.user!.firstName,
                    lastName: userStore.user!.lastName,
                    phone: userStore.user!.profile?.phone,
                }"
            />
            <p class="text-right">
                <ButtonsBaseButton
                    type="submit"
                    class="mt-4"
                    form="profile-form"
                >
                    Update Profile
                </ButtonsBaseButton>
            </p>
        </div>
    </div>
</template>
