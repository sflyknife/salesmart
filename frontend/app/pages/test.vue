<script setup lang="ts">
    const router = useRouter()
    const route = useRoute()
    const data = ref({
        test: 'test text',
    })

    const setValue = () => {
        data.value = {
            test: Date.now().toString(),
        }
    }

    const setAsync = async () => {
        const result = await new Promise<string>((resolve) => {
            setTimeout(() => {
                resolve('Async Timestamp: ' + Date.now())
            })
        })
        data.value = {
            test: result,
        }
    }
    const setRoute = () => {
        router.push(`test/${Date.now()}`)
    }

    const onSubmit = (value: { test: string }) => {
        data.value = { ...value }
    }
    watch(
        () => route.fullPath,
        (path) => {
            const match = path.match(/test\/(.+)/)
            if (match) {
                data.value = {
                    test: match[1] as string,
                }
            }
        },
        { immediate: true },
    )
</script>

<template>
    <div class="w-fit mx-auto">
        <h1>Data:</h1>
        <pre>{{ JSON.stringify(data, null, 2) }}</pre>
        <input v-model="data.test" type="text" />
        <FormsTest :form-value="data" @submit="onSubmit" />
        <div>
            <label class="flex items-center gap-2">
                <button type="button" @click="setValue">Set value</button>
                <button type="button" @click="setAsync">Set async</button>
                <button type="button" @click="setRoute">Set route</button>
            </label>
        </div>
    </div>
</template>
