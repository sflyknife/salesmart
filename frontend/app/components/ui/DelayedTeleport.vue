<script setup lang="ts">
    const props = defineProps<{
        to: string | Element
    }>()
    const teleportTarget = ref<HTMLElement | null>(null)

    const setTeleportTarget = () => {
        const to = props.to
        if (typeof to === 'string') {
            teleportTarget.value = document.querySelector(to) as HTMLElement
        } else if (to instanceof Element) {
            teleportTarget.value = to as HTMLElement
        } else {
            teleportTarget.value = null
        }
    }

    watchEffect(() => {
        setTeleportTarget()
    })
    onMounted(() => {
        setTeleportTarget()
    })
</script>
<template>
    <ClientOnly>
        <Teleport v-if="teleportTarget" :to="teleportTarget">
            <slot />
        </Teleport>
    </ClientOnly>
</template>
