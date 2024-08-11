<script setup lang="ts">
    import { usePingMutation } from '~~/graphql/mutations/ping.hook'
    import { useProductsQuery } from '~~/graphql/queries/products.hook'

    const currentPage = ref(1)

    const { data, fetching, error, executeMutation: ping } = usePingMutation()

    const { data: productData } = await useProductsQuery({
        variables: {
            page: currentPage,
        },
    })

    const { pause, resume, isActive } = useIntervalFn(
        () => {
            if (fetching.value) return
            ping({})
        },
        2000,
        {
            immediate: false,
        },
    )
</script>
<template>
    <div class="h-screen w-screen bg-slate-800 text-slate-200">
        <div v-if="error" class="text-error-500">
            {{ error.message }}
        </div>
        <ClientOnly>
            <div v-if="productData?.products">
                <div>List of Products</div>
                <ul>
                    <li
                        v-for="product in productData.products.data"
                        :key="product.id"
                    >
                        {{ product.title }}
                    </li>
                </ul>
                <div>
                    Total Pages: {{ productData.products.paginatorInfo.total }}
                </div>
            </div>
        </ClientOnly>
        <ButtonsBaseButton @click="isActive ? pause() : resume()">
            Ping
        </ButtonsBaseButton>
        <ul v-if="data">
            <li><strong>Version:</strong> {{ data.ping.version }}</li>
            <li>
                <strong>Server Time:</strong>
                {{ new Date(data.ping.timestamp) }}
            </li>
        </ul>
    </div>
</template>
