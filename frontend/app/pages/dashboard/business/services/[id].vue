<script setup lang="ts">
    import { mdiAccountWrenchOutline } from '@mdi/js'
    import { computed } from 'vue'
    import { useRoute, useRouter } from 'vue-router'
    import type { ServiceInput } from '~~/graphql/types'
    import { useServiceQuery } from '~~/graphql/queries/service.hook'
    import { useAdminServiceCreateMutation } from '~~/graphql/mutations/admin/service-create.hook'
    import { useAdminServiceUpdateMutation } from '~~/graphql/mutations/admin/service-update.hook'

    const route = useRoute()
    const router = useRouter()
    const serviceId = computed(() =>
        route.params.id === 'new' ? 0 : Number(route.params.id as string),
    )
    const messageStore = useMessageStore()

    const { data } = useServiceQuery({
        variables: {
            id: serviceId,
        },
        pause: computed(() => !serviceId.value),
        requestPolicy: 'cache-and-network',
    })

    const { executeMutation: createService, fetching: creating } =
        useAdminServiceCreateMutation()
    const { executeMutation: updateService, fetching: updating } =
        useAdminServiceUpdateMutation()

    const onSubmit = (data: ServiceInput) => {
        if (serviceId.value) {
            updateService({
                id: serviceId.value,
                input: {
                    title: data.title,
                    description: data.description,
                    rate: data.rate,
                    taxInclusive: data.taxInclusive,
                    taxCodeId: data.taxCodeId,
                    unit: data.unit,
                },
            }).then((resp) => {
                if (resp.data?.adminServiceUpdate) {
                    messageStore.fireToastMessage({
                        message: 'Service updated',
                        type: 'success',
                    })
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to update service',
                        type: 'error',
                    })
                }
            })
        } else {
            const createData = { ...data } as ServiceInput & { id?: number }
            delete createData['id']
            createService({
                input: createData,
            }).then((resp) => {
                if (resp.data?.adminServiceCreate) {
                    messageStore.fireToastMessage({
                        message: 'Service created',
                        type: 'success',
                    })
                    router.push(
                        `/dashboard/business/services/${resp.data.adminServiceCreate.id}`,
                    )
                } else {
                    const error = getErrorMessage(resp)
                    messageStore.fireToastMessage({
                        message: error.message || 'Failed to create service',
                        type: 'error',
                    })
                }
            })
        }
    }

    useDashboardMeta({
        icon: mdiAccountWrenchOutline,
        title: computed(() =>
            serviceId.value ? data.value?.service?.title || '' : 'New Service',
        ),
    })
</script>

<template>
    <div>
        <FormsBusinessService
            id="service-edit-form"
            :service="data?.service ?? null"
            @submit="onSubmit"
        />
        <ButtonsBase
            :loading="creating || updating"
            type="submit"
            form="service-edit-form"
        >
            Save
        </ButtonsBase>
    </div>
</template>
