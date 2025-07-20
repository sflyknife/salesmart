<script setup lang="ts">
    import { useRoute } from 'vue-router'
    import type { CustomerProfileDataType } from '~/types/profile'
    import { useAdminCustomerCreateMutation } from '~~/graphql/mutations/admin/customer-create.hook'
    import { useAdminCustomerUpdateMutation } from '~~/graphql/mutations/admin/customer-update.hook'
    import { useUserQuery } from '~~/graphql/queries/user.hook'
    import type {
        CustomerCreateInput,
        CustomerUpdateInput,
    } from '~~/graphql/types'
    const route = useRoute()
    const id = computed(() => Number(route.params.id as string))

    const { executeMutation: adminProfileUpdate, fetching: updating } =
        useAdminCustomerUpdateMutation()

    const { executeMutation: adminProfileCreate, fetching: creating } =
        useAdminCustomerCreateMutation()

    const imageFile = shallowRef<File | null>(null)
    const messageStore = useMessageStore()

    const imageUpdating = ref(false)
    const { data, resume } = useUserQuery({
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

    const updateProfile = (input: CustomerUpdateInput) => {
        return adminProfileUpdate({
            id: id.value,
            input,
        }).then((resp) => {
            messageStore.fireGraphQLResult(
                resp,
                'Customer updated successfully',
            )
            return resp
        })
    }

    const createProfile = (input: CustomerCreateInput) => {
        return adminProfileCreate({
            input,
        }).then((resp) => {
            messageStore.fireGraphQLResult(
                resp,
                'Customer created successfully',
            )
            const customer = resp.data?.adminCustomerCreate
            if (customer) {
                resume()
                navigateTo({
                    path: `/dashboard/customers/${customer.id}`,
                    replace: true,
                })
            }
            return resp
        })
    }
    const onProfileSubmit = (formData: CustomerProfileDataType) => {
        if (data.value?.user) {
            const input: CustomerUpdateInput = {
                firstName: formData.firstName,
                lastName: formData.lastName,
                email: formData.email,
                phone: formData.phone,
                disabled: !formData.enabled,
                emailVerified: formData.emailVerified,
            }
            updateProfile(input)
        } else {
            const input: CustomerCreateInput = {
                firstName: formData.firstName,
                lastName: formData.lastName,
                email: formData.email,
                phone: formData.phone,
                disabled: !formData.enabled,
                password: formData.password,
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
            <h2 class="text-xl font-medium my-4">Edit customer</h2>
            <FormsCustomerProfile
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
