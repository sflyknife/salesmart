<script setup lang="ts">
    export interface ProductData {
        title: string
        description: string
        price: number
        salePrice?: number | null
        onSale: boolean
        categoryId?: number
    }
    const initialData = {
        title: '',
        description: '',
        price: 0,
        salePrice: null,
        onSale: false,
    }
    const props = defineProps<{
        product?:
            | (Omit<ProductData, 'categoryId'> & {
                  liveAt?: number | null
                  categories: { id: number }[]
              })
            | null
    }>()

    const emit = defineEmits<{
        submit: [ProductData]
    }>()

    const formData = reactive<ProductData>(initialData)

    const onSubmit = () => {
        emit('submit', { ...formData })
    }

    watch(
        () => props.product,
        (product) => {
            if (product) {
                formData.title = product.title
                formData.description = product.description
                formData.price = product.price
                formData.salePrice = product.salePrice
                formData.onSale = product.onSale
                formData.categoryId = product.categories[0]?.id
            }
        },
        { immediate: true },
    )
</script>
<template>
    <form class="form-field gap-y-2" @submit.prevent="onSubmit">
        <label class="label-primary" for="title">Title:</label>
        <ControlsInput
            id="title"
            v-model="formData.title"
            class="rounded"
            name="title"
        />
        <label class="label-primary" for="category">Category:</label>
        <ControlsCategorySelect v-model="formData.categoryId" class="rounded" />
        <label class="label-primary" for="price">Price:</label>
        <ControlsMoneyInput
            id="price"
            v-model="formData.price"
            name="price"
            class="rounded"
            placeholder="Product price, eg. 10.99"
        />
        <label class="label-primary" for="sale-price">Sale Price:</label>
        <ControlsMoneyInput
            id="sale-price"
            v-model="formData.salePrice"
            name="salePrice"
            class="rounded"
            placeholder="Sale price, leave empty if not applicable"
        />
        <label class="label-primary" for="on-sale">On Sale</label>
        <div>
            <ControlsCheckbox
                id="on-sale"
                v-model="formData.onSale"
                type="checkbox"
                name="onSale"
            />
        </div>
        <label class="label-primary" for="description">Description:</label>
        <ControlsTextarea
            id="description"
            v-model="formData.description"
            name="description"
            rows="4"
            class="rounded min-w-96 text-sm"
            placeholder="Product description, eg. This is a product for..."
        />
    </form>
</template>
