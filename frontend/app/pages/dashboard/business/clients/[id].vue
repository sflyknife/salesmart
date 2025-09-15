<script setup lang="ts">
    import type { ClientCreateInput } from '~~/graphql/types'
    import { useAdminClientQuery } from '~~/graphql/queries/admin/client.hook'
    import { useAdminClientCreateMutation } from '~~/graphql/mutations/admin/client-create.hook'
    import { useAdminClientUpdateMutation } from '~~/graphql/mutations/admin/client-update.hook'
    import {
        mdiBriefcaseAccountOutline,
        mdiBriefcasePlusOutline,
    } from '@mdi/js'

    const route = useRoute()
    const router = useRouter()
    const clientId = computed(() =>
        route.params.id === 'new' ? 0 : Number(route.params.id as string),
    )
    const messageStore = useMessageStore()

    const { data } = useAdminClientQuery({
        variables: {
            id: clientId,
        },
        pause: computed(() => !clientId.value),
        // requestPolicy: 'network-only',
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: createClient, fetching: creating } =
        useAdminClientCreateMutation()
    const { executeMutation: updateClient, fetching: updating } =
        useAdminClientUpdateMutation()

    const onSubmit = (data: ClientCreateInput & { id?: number }) => {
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
            if ('id' in data) {
                delete data.id
            }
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
    const { setDashboardMeta } = useDashboardMeta({
        icon: clientId.value
            ? mdiBriefcaseAccountOutline
            : mdiBriefcasePlusOutline,
        title: clientId.value ? '' : 'New Client',
    })
    watch(
        () => data?.value?.adminClient,
        (client) => {
            console.log('client changed', client)
            if (client) {
                setDashboardMeta(
                    {
                        title: client.title,
                    },
                    false,
                )
                console.log('setTitle', client.title)
            } else {
                setDashboardMeta(
                    {
                        title: 'New Client',
                    },
                    false,
                )
                console.log('setTitle', 'New Client')
            }
        },
        {
            flush: 'post',
        },
    )
</script>
<template>
    <div>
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
