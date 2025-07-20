<script setup lang="ts">
    import { mdiCart } from '@mdi/js'

    const shoppingCartStore = useShoppingCartStore()
</script>
<template>
    <NuxtLink to="/shopping-cart" class="link-primary block relative group">
        <SvgIcon class="inline-block" :icon="mdiCart" />
        <ClientOnly>
            <span
                v-if="shoppingCartStore.itemCount"
                class="flex text-xs w-5 h-5 items-center justify-center absolute right-0 top-0 pane-primary rounded-full translate-x-1/2 -translate-y-1/2 leading-none"
            >
                {{ shoppingCartStore.itemCount }}
            </span>
        </ClientOnly>
        <WidgetsTooltip position="bottom"> Shopping cart </WidgetsTooltip>
    </NuxtLink>
</template>
