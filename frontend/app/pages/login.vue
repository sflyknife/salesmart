<script setup lang="ts">
    import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

    const router = useRouter()
    const userStore = useUserStore()
    const onSuccess = (user: UserFragment) => {
        userStore.setUser(user)
        router.push('/')
    }
</script>
<template>
    <div class="absolute inset-0 flex flex-col justify-center pane grow">
        <FormsLogin
            class="w-fit mx-auto flex flex-col justify-center"
            @success="onSuccess"
        />
    </div>
</template>
