<script setup lang="ts">
    import { useCategoriesQuery } from '~~/graphql/queries/categories.hook'
    defineProps<{
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary'
        error?: string | boolean
        borderless?: boolean
        showEmpty?: boolean
    }>()

    const { data, fetching } = useCategoriesQuery({
        requestPolicy: 'cache-and-network',
    })
    const value = defineModel<number | string>()
    const onChange = (e: Event) => {
        const target = e.target as HTMLSelectElement
        if (target.value) {
            value.value = Number(target.value)
        }
    }
</script>
<template>
    <select
        :class="{
            border: !borderless,
            'p-1': size === 'sm',
            'p-2': size === 'md' || !size,
            'p-3': size === 'lg',
            'input-error': error,
            'input-primary': (variant === 'primary' || !variant) && !error,
            'input-secondary': variant === 'secondary' && !error,
        }"
        @change="onChange"
    >
        <option v-if="fetching" disabled>Loading...</option>
        <template v-else>
            <option v-if="!value || showEmpty" value="">Select Category</option>
            <option
                v-for="category in data?.categories.data"
                :key="category.id"
                :value="category.id"
                :selected="
                    typeof value === 'string'
                        ? category.slug === value
                        : category.id === value
                "
            >
                {{ category.title }}
            </option>
        </template>
    </select>
</template>
