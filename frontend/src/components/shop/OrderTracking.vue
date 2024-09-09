<script setup lang="ts">
    import dayjs from 'dayjs'
    defineProps<{
        solo?: boolean
        index?: number
        isAdmin?: boolean
        dispatch: {
            courier: string
            trackingNumber: string
            trackingUrl?: string | null
            createdAt: number
        }
    }>()
</script>
<template>
    <div>
        <span v-if="solo">
            Dispathed on
            {{ dayjs(dispatch.createdAt).format('ll') }}.
            {{ isAdmin ? 'The' : 'Your' }} package is with
            <span class="font-medium">{{ dispatch.courier }}</span
            >, tracking number is
            <a
                v-if="dispatch.trackingUrl"
                class="link-primary"
                :href="dispatch.trackingUrl"
                >{{ dispatch.trackingNumber }}</a
            >
            <span v-else>{{ dispatch.trackingNumber }}</span
            >.
        </span>
        <span v-else>
            Package #{{ (index ?? 0) + 1 }}, on
            {{ dayjs(dispatch.createdAt).format('ll') }}.
            {{ isAdmin ? 'The' : 'Your' }}
            package is with
            <span class="font-medium">{{ dispatch.courier }}</span
            >, tracking number
            <a
                v-if="dispatch.trackingUrl"
                class="link-primary"
                :href="dispatch.trackingUrl"
                >{{ dispatch.trackingNumber }}</a
            >
            <span v-else>{{ dispatch.trackingNumber }}</span
            >.
        </span>
    </div>
</template>
