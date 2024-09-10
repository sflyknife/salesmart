<script setup lang="ts">
    import dayjs from 'dayjs'

    const startTimeStamp = ref(dayjs().startOf('year').valueOf())
    const endTimeStamp = ref(Date.now())

    const startDate = computed<string>({
        get: () => dayjs(startTimeStamp.value).format('YYYY-MM-DD'),
        set: (value) => {
            startTimeStamp.value = dayjs(value).valueOf()
        },
    })

    const endDate = computed<string>({
        get: () => dayjs(endTimeStamp.value).format('YYYY-MM-DD'),
        set: (value) => {
            endTimeStamp.value = dayjs(value).valueOf()
        },
    })
</script>
<template>
    <div>
        <AdminDashboardTitle> Reports </AdminDashboardTitle>
        <div>
            <div
                class="flex items-center space-x-4 pane-primary w-fit pl-2 rounded"
            >
                <label>Start Date</label>
                <ControlsInput v-model="startDate" type="date" />
                <label>End Date</label>
                <ControlsInput
                    v-model="endDate"
                    type="date"
                    class="rounded-r"
                />
            </div>
        </div>
        <div class="grid grid-cols-2 gap-8">
            <h3 class="col-span-2 font-semibold label-primary py-4 text-xl">
                Customer Reports
            </h3>
            <CustomerReportsByOrders
                :start="startTimeStamp"
                :end="endTimeStamp"
            />
            <CustomerReportsByOrderAmount
                :start="startTimeStamp"
                :end="endTimeStamp"
            />
            <h3 class="col-span-2 font-semibold label-primary py-4 text-xl">
                Sales Reports
            </h3>
            <AdminReportProducts
                :start="startTimeStamp"
                :end="endTimeStamp"
                flag="by-qty"
            />
            <AdminReportProducts
                :start="startTimeStamp"
                :end="endTimeStamp"
                flag="by-amount"
            />
        </div>
    </div>
</template>
