<script setup lang="ts">
    import type { WarehouseDataType } from '~/types/warehouse'
    import type { WarehouseFragment } from '~~/graphql/fragments/warehouse-fragment.hook'

    const initialData = {
        title: '',
        description: '',
        phone: '',
        image: {
            path: '',
        },
        address: {
            title: '',
            address1: '',
            address2: '',
            city: '',
            suburb: '',
            region: '',
            postcode: '',
        },
    }

    const props = defineProps<{
        warehouse?: WarehouseFragment | null
    }>()

    const data = ref<WarehouseDataType>(initialData)
    const uploadedImage = shallowRef<File | null>(null)

    const emit = defineEmits<{
        submit: [
            {
                data: WarehouseDataType
                image: File | null
            },
        ]
    }>()

    const onSubmit = (e: Event) => {
        const form = e.target as HTMLFormElement
        if (!form.checkValidity()) {
            form.reportValidity()
            console.log('invalid')
            return
        }
        emit('submit', {
            data: data.value,
            image: uploadedImage.value,
        })
    }

    watch(
        () => props.warehouse,
        (wh) => {
            data.value = wh
                ? {
                      title: wh.title,
                      description: wh.description,
                      image: wh.image ?? { path: '' },
                      phone: wh.phone ?? '',
                      address: {
                          title: wh.address?.title ?? '',
                          address1: wh.address?.address1 ?? '',
                          address2: wh.address?.address2 ?? '',
                          city: wh.address?.city ?? '',
                          suburb: wh.address?.suburb ?? '',
                          region: wh.address?.region ?? '',
                          postcode: wh.address?.postcode ?? '',
                      },
                  }
                : { ...initialData }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <form class="grid grid-cols-2 items-start gap-8" @submit.prevent="onSubmit">
        <div class="">
            <FormsImageUploadForm
                :image-src="data.image?.path"
                size="sm"
                rounded
                @update:image="uploadedImage = $event"
            />
        </div>
        <div class="w-96 text-sm">
            <div class="form-field gap-2">
                <label for="warehouse-title" class="label-primary"
                    >Title*</label
                >
                <ControlsInput
                    id="warehouse-title"
                    v-model="data.title"
                    required
                    name="title"
                    class="rounded"
                />
                <label for="warehouse-phone" class="label-primary"
                    >Phone*</label
                >
                <ControlsInput
                    id="warehouse-phone"
                    v-model="data.phone"
                    name="phone"
                    class="rounded"
                    required
                />
                <label for="warehouse-description" class="label-primary"
                    >Description*</label
                >
                <ControlsTextarea
                    id="warehouse-description"
                    v-model="data.description"
                    name="description"
                    required
                    class="rounded"
                />
            </div>
            <h3 class="font-medium mb-4 text-lg">Address</h3>
            <FormsAddressFields
                v-model="data.address"
                class="form-field gap-2"
                name="warehouse-address"
            />
        </div>
    </form>
</template>
