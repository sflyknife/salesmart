<script setup lang="ts">
    withDefaults(
        defineProps<{
            cols?: number
            rows?: number
            rowClass?: string
        }>(),
        {
            cols: 4,
            rows: 4,
            rowClass: '',
        },
    )
    defineOptions({
        inheritAttrs: false,
    })
</script>
<template>
    <div
        v-for="i in rows"
        :key="`skeleton-${i}`"
        class="grid animate-pulse h-24"
        :class="rowClass"
    >
        <div
            v-for="col in cols"
            :key="`skeleton-${i}-${col}`"
            class="pane-secondary rounded"
        ></div>
    </div>
</template>
