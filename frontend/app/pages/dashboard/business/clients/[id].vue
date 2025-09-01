<script setup lang="ts">
    import type { ClientCreateInput } from '~~/graphql/types'
    import { useAdminClientQuery } from '~~/graphql/queries/admin/client.hook'
    import { useAdminClientCreateMutation } from '~~/graphql/mutations/admin/client-create.hook'
    import { useAdminClientUpdateMutation } from '~~/graphql/mutations/admin/client-update.hook'

    const route = useRoute()
    const router = useRouter()
    const clientId = computed(() =>
        route.params.id === 'new' ? 0 : Number(route.params.id as string),
    )
    const messageStore = useMessageStore()

    const { data, fetching } = useAdminClientQuery({
        variables: {
            id: clientId,
        },
        pause: computed(() => !clientId.value),
        requestPolicy: 'cache-and-network',
    })
    const { executeMutation: createClient, fetching: creating } =
        useAdminClientCreateMutation()
    const { executeMutation: updateClient, fetching: updating } =
        useAdminClientUpdateMutation()

    const onSubmit = (data: ClientCreateInput) => {
        if (clientId.value) {
            updateClient({
                id: clientId.value,
                input: {
                    title: data.title,
                    email: data.email,
                    contactName: data.contactName,
                    businessName: data.businessName,
                    phone: data.phone,
                },
            }).then((resp) => {
                if (resp.data?.adminClientUpdate) {
                    messageStore.fireToastMessage({
                        message: 'Client updated',
                        type: 'success',
                    })
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to update client',
                        type: 'error',
                    })
                }
            })
        } else {
            createClient({
                input: data,
            }).then((resp) => {
                if (resp.data?.adminClientCreate) {
                    messageStore.fireToastMessage({
                        message: 'Client created',
                        type: 'success',
                    })
                    router.push(
                        `/dashboard/business/clients/${resp.data.adminClientCreate.id}`,
                    )
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to create client',
                        type: 'error',
                    })
                }
            })
        }
    }
</script>
<template>
    <div>
        <h2 class="label-primary text-lg font-semibold">
            {{
                data?.adminClient?.id
                    ? `Client: ${data.adminClient.title}`
                    : fetching
                      ? 'Client: ...'
                      : 'New Client'
            }}
        </h2>
        <FormsBusinessClient
            id="client-edit-form"
            :client="data?.adminClient"
            @submit="onSubmit"
        />
        <ButtonsBase
            :loading="creating || updating"
            type="submit"
            form="client-edit-form"
        >
            Save
        </ButtonsBase>
    </div>
</template>
