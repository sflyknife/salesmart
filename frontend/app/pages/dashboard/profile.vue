<script setup lang="ts">
    import type { BaseProfileDataType } from '~/types/profile'
    import { useMeUpdateMutation } from '~~/graphql/mutations/me-update.hook'
    import { useMeQuery } from '~~/graphql/queries/me.hook'
    import type { MeInput } from '~~/graphql/types'

    const { data } = useMeQuery({
        requestPolicy: 'cache-and-network',
        variables: {},
    })
    const messageStore = useMessageStore()

    const { executeMutation, fetching: updating } = useMeUpdateMutation()

    const onUpload = async (event: Event) => {
        if (!data?.value?.me) {
            return
        }

        const file = (event.target as HTMLFormElement).file.files[0]

        const resp = await executeMutation({
            input: {
                image: file,
            },
        })
        messageStore.fireGraphQLResult(
            resp,
            'Profile image updated successfully',
        )
    }

    const onSubmit = async (data: BaseProfileDataType) => {
        const input: MeInput = {
            firstName: data.firstName,
            lastName: data.lastName,
            phone: data.phone,
        }
        if (Object.keys(input).length === 0) {
            return
        }
        const resp = await executeMutation({
            input,
        })
        messageStore.fireGraphQLResult(resp, 'Profile updated successfully')
    }
</script>
<template>
    <div v-if="data" class="grid grid-cols-2 gap-8">
        <div class="max-w-96">
            <FormsImageUploadForm
                id="image-upload"
                :image-src="data.me?.profile?.image?.path"
                with-button
                rounded
                size="sm"
                :uploading="updating"
                @submit.prevent="onUpload"
            />
        </div>
        <div>
            <div class="font-medium text-2xl mb-8">Edit My Profile</div>
            <FormsBaseProfile
                id="profile-form"
                :user="data.me"
                @submit="onSubmit"
            />
            <p class="text-right">
                <ButtonsBase
                    type="submit"
                    class="mt-4"
                    form="profile-form"
                    :loading="updating"
                >
                    Update Profile
                </ButtonsBase>
            </p>
        </div>
    </div>
</template>
