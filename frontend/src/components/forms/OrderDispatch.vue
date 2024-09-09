<script setup lang="ts">
    import { mdiTruckFast } from '@mdi/js'

    const onSubmit = (e: Event) => {
        e.preventDefault()
    }
</script>
<template>
    <form class="flex items-center" @submit.prevent="onSubmit">
        <label for="courier" class="mr-2">Select Courier</label>
        <ControlsSelect id="courier" name="courier" class="rounded mr-2">
            <option value="nzpost">NZ Post</option>
            <option value="dhl">DHL</option>
            <option value="fedex">FedEx</option>
            <option value="custom">Custom</option>
        </ControlsSelect>
        <label for="tracking" class="mr-2">Tracking Number</label>
        <ControlsInput
            id="tracking"
            name="tracking"
            placeholder="Tracking Number"
            class="rounded"
        />
        <ButtonsBase
            type="submit"
            class="button-primary justify-self-end ml-auto"
        >
            <SvgIcon :icon="mdiTruckFast" class="inline-block" />
            Dispatch
        </ButtonsBase>
    </form>
</template>
