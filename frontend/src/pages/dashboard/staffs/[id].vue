<script setup lang="ts">
    import { useRoute } from 'vue-router'
    import type { StaffProfileDataType } from '~/types/profile'
    import { useAdminStaffCreateMutation } from '~~/graphql/mutations/admin/staff-create.hook'
    import { useAdminStaffUpdateMutation } from '~~/graphql/mutations/admin/staff-update.hook'
    import { useUserQuery } from '~~/graphql/queries/user.hook'
    import type { StaffCreateInput, StaffUpdateInput } from '~~/graphql/types'
    const route = useRoute()
    const id = computed(() => Number(route.params.id as string))

    const { executeMutation: adminProfileUpdate, fetching: updating } =
        useAdminStaffUpdateMutation()

    const { executeMutation: adminProfileCreate, fetching: creating } =
        useAdminStaffCreateMutation()

    const imageFile = shallowRef<File | null>(null)
    const messageStore = useMessageStore()

    const imageUpdating = ref(false)
    const { data } = useUserQuery({
        variables: {
            id,
        },
        pause: !id.value,
        requestPolicy: 'cache-and-network',
    })
    const onUpload = (e: Event) => {
        const form = e.target as HTMLFormElement
        const file = form.file.files[0]
        if (!file) {
            return
        }
        imageUpdating.value = true
        const input = {
            image: file,
        }
        updateProfile(input).finally(() => {
            imageUpdating.value = false
        })
    }

    const updateProfile = (input: StaffUpdateInput) => {
        return adminProfileUpdate({
            id: id.value,
            input,
        }).then((resp) => {
            messageStore.fireGraphQLResult(resp, 'Staff updated successfully')
            return resp
        })
    }

    const createProfile = (input: StaffCreateInput) => {
        return adminProfileCreate({
            input,
        }).then((resp) => {
            messageStore.fireGraphQLResult(resp, 'Staff created successfully')
            const staff = resp.data?.adminStaffCreate
            if (staff) {
                data.value = { user: staff }
                navigateTo({
                    path: `/dashboard/staffs/${staff.id}`,
                    replace: true,
                })
            }
            return resp
        })
    }
    const onProfileSubmit = (formData: StaffProfileDataType) => {
        console.log('onProfileSubmit', formData)
        if (data.value?.user) {
            const input: StaffUpdateInput = {
                firstName: formData.firstName,
                lastName: formData.lastName,
                email: formData.email,
                phone: formData.phone,
                disabled: !formData.enabled,
                roleId: formData.roleId,
            }
            updateProfile(input)
        } else {
            const input: StaffCreateInput = {
                firstName: formData.firstName,
                lastName: formData.lastName,
                email: formData.email,
                phone: formData.phone,
                disabled: !formData.enabled,
                password: formData.password,
                roleId: formData.roleId,
            }
            if (imageFile.value) {
                input.image = imageFile.value
            }
            createProfile(input)
        }
    }
</script>
<template>
    <div class="grid grid-cols-2">
        <div class="max-w-96">
            <FormsImageUploadForm
                id="image-upload"
                :image-src="data?.user?.profile?.image?.path"
                :with-button="Boolean(data?.user)"
                rounded
                size="sm"
                :uploading="imageUpdating"
                @submit.prevent="onUpload"
                @update:image="imageFile = $event"
            />
        </div>
        <div>
            <h2 class="text-xl font-medium my-4">Edit staff</h2>
            <FormsStaffProfile
                id="user-profile-form"
                :user="data?.user"
                @submit="onProfileSubmit"
            />
            <div class="text-right">
                <ButtonsBase
                    :loading="updating || creating"
                    class="mt-4"
                    type="submit"
                    form="user-profile-form"
                >
                    {{ data?.user ? 'Update' : 'Create' }}
                </ButtonsBase>
            </div>
        </div>
    </div>
</template>
