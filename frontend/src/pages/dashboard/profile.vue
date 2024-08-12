<script setup lang="ts">
    import { useProfileImageUploadMutation } from '~~/graphql/mutations/profileImageUpload.hook'
    const userStore = useUserStore()
    const { executeMutation: uploadImage, fetching } =
        useProfileImageUploadMutation()

    const onUpload = async (event: Event) => {
        const file = (event.target as HTMLFormElement).file.files[0]

        await uploadImage({
            input: {
                image: file,
                userId: userStore.user!.id,
            },
        })
    }
</script>
<template>
    <div v-if="userStore.user" class="grid grid-cols-2 gap-8">
        <div>
            <div class="pane-secondary aspect-square rounded-lg max-w-96">
                <UploadedImage
                    v-if="userStore.user.profile.image"
                    :src="userStore.user.profile.image.path"
                    alt="Profile Image"
                    class="rounded-lg w-full h-full block object-contain"
                />
            </div>
            <form
                enctype="multipart/form-data"
                name="profile-image-form"
                @submit.prevent="onUpload"
            >
                <div class="mb-2">
                    <input type="file" name="file" class="mt-4" />
                </div>
                <div>
                    <ButtonsBaseButton
                        type="submit"
                        size="sm"
                        :loading="fetching"
                        >Upload Photo</ButtonsBaseButton
                    >
                </div>
            </form>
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
