<script setup lang="ts">
    import { mdiCart } from '@mdi/js'

    const shoppingCartStore = useShoppingCartStore()
</script>
<template>
    <NuxtLink to="/shopping-cart" class="link-primary block relative">
        <SvgIcon class="inline-block" :icon="mdiCart" />
        <ClientOnly>
            <span
                v-if="shoppingCartStore.itemCount"
                class="flex text-xs w-5 h-5 items-center justify-center absolute right-0 top-0 pane-primary rounded-full translate-x-1/2 -translate-y-1/2 leading-none"
            >
                {{ shoppingCartStore.itemCount }}
            </span>
            <div
                class="absolute flex flex-col items-center justify-center w-fit"
            >
                <TransitionsSlideUpGroup>
                    <div
                        v-for="(item, i) in shoppingCartStore.newAddedItems"
                        :key="`flash-${item.slug}-${i}`"
                        :delay="5000"
                        class="pane-primary box-primary text-xs shadow px-2 py-1 rounded font-medium text-nowrap mb-2"
                    >
                        + {{ item.quantity }}
                    </div>
                </TransitionsSlideUpGroup>
            </div>
        </ClientOnly>
    </NuxtLink>
</template>
