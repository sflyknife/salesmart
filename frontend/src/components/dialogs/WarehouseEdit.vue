<script setup lang="ts">
    import type { WarehouseDataType } from '~/types/warehouse'
    import type { WarehouseFragment } from '~~/graphql/fragments/warehouse-fragment.hook'
    import { useAdminWarehouseCreateMutation } from '~~/graphql/mutations/admin/warehouse-create.hook'
    import { useAdminWarehouseUpdateMutation } from '~~/graphql/mutations/admin/warehouse-update.hook'

    const props = defineProps<{
        warehouse?: WarehouseFragment | null
    }>()

    const open = defineModel<boolean>({ default: false })
    const messageStore = useMessageStore()

    const { executeMutation: createWarehouse, fetching: creating } =
        useAdminWarehouseCreateMutation()
    const { executeMutation: updateWarehouse, fetching: updating } =
        useAdminWarehouseUpdateMutation()

    const onCreate = async (d: {
        data: WarehouseDataType
        image: File | null
    }) => {
        console.log('create', d)
        const resp = await createWarehouse({
            input: {
                ...d.data,
                image: d.image,
            },
        })

        if (resp.data?.adminWarehouseCreate) {
            messageStore.fireToastMessage({
                message: 'Warehouse created successfully',
                type: 'success',
            })
            open.value = false
        } else {
            const error = getErrorMessage(resp)
            messageStore.fireToastMessage({
                message: error.message || 'Failed to create warehouse',
                type: 'error',
            })
        }
    }

    const onUpdate = async (d: {
        data: WarehouseDataType
        image: File | null
    }) => {
        const id = props.warehouse?.id || 0
        if (!id) {
            return
        }

        const resp = await updateWarehouse({
            id,
            input: {
                ...d.data,
                image: d.image,
            },
        })

        if (resp.data?.adminWarehouseUpdate) {
            messageStore.fireToastMessage({
                message: 'Warehouse updated successfully',
                type: 'success',
            })
            open.value = false
        } else {
            const error = getErrorMessage(resp)
            messageStore.fireToastMessage({
                message: error.message || 'Failed to update warehouse',
                type: 'error',
            })
        }
    }
</script>
<template>
    <OverlaysDialog
        v-model="open"
        :title="warehouse ? 'Edit warehouse' : 'New warehouse'"
        backdrop
    >
        <FormsWarehouse
            id="warehouse-form"
            :warehouse="warehouse"
            @submit="warehouse?.id ? onUpdate($event) : onCreate($event)"
        />
        <template #buttons="{ close }">
            <ButtonsBase
                variant="secondary"
                class="mr-2"
                :disabled="creating"
                @click="close()"
                >Cancel</ButtonsBase
            >
            <ButtonsBase
                type="submit"
                form="warehouse-form"
                :loading="creating || updating"
                >Save</ButtonsBase
            >
        </template>
    </OverlaysDialog>
</template>
