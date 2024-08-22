<script setup lang="ts">
    import { useRoute } from 'vue-router'
    import { useUserQuery } from '~~/graphql/queries/user.hook'
    const route = useRoute()
    const id = computed(() => Number(route.params.id as string))

    const { data } = useUserQuery({
        variables: {
            id,
        },
        pause: !id.value,
        requestPolicy: 'cache-and-network',
    })
</script>
<template>
    <div v-if="data?.user">
        <h1>Customer</h1>
        <FormsBaseProfile :profile="data!.user" />
    </div>
</template>
