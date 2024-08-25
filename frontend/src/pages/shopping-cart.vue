<script setup lang="ts">
    const shoppingCartStore = useShoppingCartStore()
</script>
<template>
    <div class="pane">
        <div class="container mx-auto">
            <LayoutPageTitle>Shopping Cart</LayoutPageTitle>
            {{ shoppingCartStore.items.length }}
        </div>
    </div>
</template>
