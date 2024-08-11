<script setup lang="ts">
    import type { User } from '~~/graphql/types'

    const router = useRouter()
    const userStore = useUserStore()
    const onSuccess = (user: User) => {
        userStore.setUser(user)
        router.push('/')
    }
</script>
<template>
    <div class="h-full flex flex-col justify-center pane">
        <FormsLogin
            class="w-fit mx-auto flex flex-col justify-center"
            @success="onSuccess"
        />
    </div>
</template>
