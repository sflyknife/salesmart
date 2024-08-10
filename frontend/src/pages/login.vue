<script setup lang="ts">
    const router = useRouter()
    const onSuccess = () => {
        router.push('/')
    }
</script>
<template>
    <div class="h-full flex flex-col justify-center">
        <FormsLogin
            class="w-fit mx-auto flex flex-col justify-center"
            @success="onSuccess"
        />
    </div>
</template>
