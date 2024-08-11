<script setup lang="ts">
    import {
        mdiAccountGroup,
        mdiAccountTieHat,
        mdiFileTableBoxMultiple,
    } from '@mdi/js'
</script>

<template>
    <div>Admin menu</div>
    <div>
        <div><SvgIcon :icon="mdiAccountGroup" /> Customer</div>
        <div><SvgIcon :icon="mdiAccountTieHat" /> Staff</div>
        <div><SvgIcon :icon="mdiFileTableBoxMultiple" /> Categories</div>
    </div>
</template>
