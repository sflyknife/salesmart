<script setup lang="ts">
    import type { WarehouseFragment } from '~~/graphql/fragments/warehouse-fragment.hook'
    const props = defineProps<{
        warehouse?: WarehouseFragment | null
    }>()

    const initialData = {
        id: 0,
        title: '',
        description: '',
        image: {
            path: '',
        },
    }

    const data = shallowRef(initialData)

    const emit = defineEmits<{
        submit: [typeof initialData]
    }>()
    const onSubmit = () => {
        emit('submit', data.value)
    }

    watch(
        () => props.warehouse,
        (wh) => {
            data.value = wh
                ? {
                      id: wh.id,
                      title: wh.title,
                      description: wh.description,
                      image: wh.image ?? { path: '' },
                  }
                : { ...initialData }
        },
        {
            immediate: true,
        },
    )
</script>
<template>
    <div class="grid grid-cols-2 items-start gap-8">
        <div class="">
            <FormsImageUploadForm
                :image-src="data.image?.path"
                size="sm"
                rounded
            />
        </div>
        <div class="w-96 text-sm">
            <form class="form-field gap-2" @submit.prevent="onSubmit">
                <label for="warehouse-title" class="label-primary">Title</label>
                <ControlsInput
                    id="warehouse-title"
                    v-model="data.title"
                    required
                    name="title"
                    class="rounded"
                />
                <label for="warehouse-description" class="label-primary"
                    >Description</label
                >
                <ControlsTextarea
                    id="warehouse-description"
                    v-model="data.description"
                    name="description"
                    required
                    class="rounded"
                />
            </form>
            <h3 class="font-medium mb-4 text-lg">Address:</h3>
            <FormsAddress name="warehouse-address" />
        </div>
    </div>
</template>
