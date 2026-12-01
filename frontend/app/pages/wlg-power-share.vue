<script setup lang="ts">
    /**
     * Standalone shared power bill calculator. Adds 15% GST to entered charges,
     * splits fixed costs equally, and divides variable costs across occupancy
     * layers based on each person's days present. Day counts represent overlapping
     * periods from a common starting point; actual arrival dates are not tracked.
     */
    const GST_RATE = 0.15

    const billingDays = ref<number | null>(null)
    const fixedCharge = ref<number | null>(null)
    const variableCharge = ref<number | null>(null)

    interface Person {
        name: string
        days: number | null
    }

    const persons = ref<Person[]>([
        { name: 'A', days: null },
        { name: 'B', days: null },
    ])

    const addPerson = () => {
        const nextLetter = String.fromCharCode(65 + persons.value.length)
        persons.value.push({ name: nextLetter, days: null })
    }

    const removePerson = (index: number) => {
        if (persons.value.length > 2) {
            persons.value.splice(index, 1)
        }
    }

    interface PersonResult {
        name: string
        days: number
        fixedShare: number
        variableShare: number
        total: number
        breakdown: string
    }

    interface CalcResult {
        fixedWithGst: number
        variableWithGst: number
        dailyRate: number
        totalDays: number
        persons: PersonResult[]
        grandTotal: number
    }

    const result = ref<CalcResult | null>(null)

    const fmt = (n: number) => n.toFixed(2)

    const calculate = () => {
        const D = billingDays.value
        const fc = fixedCharge.value
        const vc = variableCharge.value

        if (!D || !fc || !vc) return
        if (persons.value.some((p) => !p.name || p.days === null)) return

        const validPersons = persons.value.map((p) => ({
            name: p.name,
            days: p.days as number,
        }))

        const n = validPersons.length
        const fixedWithGst = fc * (1 + GST_RATE)
        const variableWithGst = vc * (1 + GST_RATE)
        const dailyRate = variableWithGst / D

        // Sort descending by days (most days first = person present longest)
        const sorted = [...validPersons].sort((a, b) => b.days - a.days)

        // Build layers: each layer is a range of days and the count of persons present
        // Layer boundaries are the unique day values
        const boundaries = [0, ...sorted.map((p) => p.days)].filter(
            (v, i, arr) => arr.indexOf(v) === i,
        )
        boundaries.sort((a, b) => a - b)

        // For each person, accumulate variable cost across layers they participate in
        const variableByPerson: Record<string, number> = {}
        const variableBreakdownByPerson: Record<string, string[]> = {}
        validPersons.forEach((p) => {
            variableByPerson[p.name] = 0
            variableBreakdownByPerson[p.name] = []
        })

        for (let i = 0; i < boundaries.length - 1; i++) {
            const layerStart = boundaries[i] as number
            const layerEnd = boundaries[i + 1] as number
            const layerDays = layerEnd - layerStart
            const presentPersons = sorted.filter((p) => p.days >= layerEnd)
            const count = presentPersons.length
            if (count === 0 || layerDays === 0) continue

            const costPerPerson = (layerDays * dailyRate) / count
            presentPersons.forEach((p) => {
                variableByPerson[p.name] =
                    (variableByPerson[p.name] ?? 0) + costPerPerson
                variableBreakdownByPerson[p.name]?.push(
                    count > 1
                        ? `${layerDays}d ÷ ${count} × ${fmt(dailyRate)} = ${fmt(costPerPerson)}`
                        : `${layerDays}d × ${fmt(dailyRate)} = ${fmt(
                              layerDays * dailyRate,
                          )}`,
                )
            })
        }

        const fixedPerPerson = fixedWithGst / n

        const personResults: PersonResult[] = validPersons.map((p) => {
            const varShare = variableByPerson[p.name] ?? 0
            const total = fixedPerPerson + varShare
            const varParts = (variableBreakdownByPerson[p.name] ?? []).join(
                ') + (',
            )
            const breakdown =
                `${fmt(fixedWithGst)} ÷ ${n}` +
                (varParts ? ` + (${varParts})` : '') +
                ` = ${fmt(total)}`
            return {
                name: p.name,
                days: p.days,
                fixedShare: fixedPerPerson,
                variableShare: varShare,
                total,
                breakdown,
            }
        })

        const grandTotal = fixedWithGst + variableWithGst

        result.value = {
            fixedWithGst,
            variableWithGst,
            dailyRate,
            totalDays: D,
            persons: personResults,
            grandTotal,
        }
    }
</script>

<template>
    <div class="pane h-full">
        <div
            class="container mx-auto w-fit overflow-y-auto overflow-x-hidden p-6"
        >
            <h1 class="label-primary mb-6 text-2xl font-bold">
                WLG Power Bill Splitter
            </h1>

            <!-- Charges -->
            <div class="pane box-primary mb-6 rounded-lg border p-4">
                <h2 class="label-secondary mb-4 text-lg font-semibold">
                    Bill Details
                </h2>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label
                            class="label-primary mb-1 block text-sm font-medium"
                        >
                            Billing Days
                        </label>
                        <ControlsInput
                            v-model="billingDays"
                            type="number"
                            placeholder="e.g. 30"
                        />
                    </div>
                    <div>
                        <label
                            class="label-primary mb-1 block text-sm font-medium"
                        >
                            Fixed Charge ($)
                        </label>
                        <ControlsInput
                            v-model="fixedCharge"
                            type="number"
                            placeholder="e.g. 57.00"
                        />
                    </div>
                    <div>
                        <label
                            class="label-primary mb-1 block text-sm font-medium"
                        >
                            Variable Charge ($)
                        </label>
                        <ControlsInput
                            v-model="variableCharge"
                            type="number"
                            placeholder="e.g. 47.27"
                        />
                    </div>
                </div>
                <p class="label-secondary mt-2 text-xs opacity-70">
                    All amounts are GST-exclusive. GST (15%) will be added
                    automatically.
                </p>
            </div>

            <!-- Persons -->
            <div class="pane box-primary mb-6 rounded-lg border p-4">
                <h2 class="label-secondary mb-4 text-lg font-semibold">
                    Persons
                </h2>
                <div class="space-y-3">
                    <div
                        v-for="(person, index) in persons"
                        :key="index"
                        class="flex items-center gap-3"
                    >
                        <div>
                            <label
                                class="label-primary mb-1 block text-sm font-medium"
                            >
                                Name
                            </label>
                            <ControlsInput
                                v-model="person.name"
                                placeholder="A"
                            />
                        </div>
                        <div>
                            <label
                                class="label-primary mb-1 block text-sm font-medium"
                            >
                                Days using power
                            </label>
                            <ControlsInput
                                v-model="person.days"
                                type="number"
                                placeholder="e.g. 30"
                            />
                        </div>
                        <ButtonsBase
                            v-if="persons.length > 2"
                            variant="danger"
                            size="sm"
                            class="mt-5"
                            @click="removePerson(index)"
                        >
                            Remove
                        </ButtonsBase>
                    </div>
                </div>
                <button class="link-primary mt-3 text-sm" @click="addPerson">
                    + Add person
                </button>
                <p class="label-secondary mt-2 text-xs opacity-70">
                    The person with fewer days is assumed to have joined / left
                    during the billing period.
                </p>
            </div>

            <ButtonsBase class="w-full" @click="calculate">
                Calculate Split
            </ButtonsBase>

            <!-- Results -->
            <div
                v-if="result"
                class="pane-primary box-primary mt-6 rounded-lg border p-4 font-mono text-sm"
            >
                <h2 class="label-primary mb-3 font-sans text-lg font-semibold">
                    Bill Breakdown
                </h2>
                <div class="label-primary hidden space-y-1">
                    <p>
                        Fixed charge: {{ fmt(fixedCharge!) }} × 1.15 =
                        <strong>{{ fmt(result.fixedWithGst) }}</strong>
                    </p>
                    <p>
                        Variable charge: {{ fmt(variableCharge!) }} × 1.15 =
                        <strong>{{ fmt(result.variableWithGst) }}</strong>
                    </p>
                    <p>
                        Variable charge / day =
                        {{ fmt(result.variableWithGst) }} ÷
                        {{ result.totalDays }} =
                        <strong>{{ fmt(result.dailyRate) }}</strong>
                    </p>
                    <p>
                        Total (inc. GST):
                        <strong>{{ fmt(result.grandTotal) }}</strong>
                    </p>
                </div>

                <hr class="box-primary my-3 hidden" />

                <p class="label-secondary mb-2 font-sans text-sm font-medium">
                    Days:
                    {{
                        result.persons
                            .map((p) => `${p.name}=${p.days}`)
                            .join(', ')
                    }}
                    / {{ result.totalDays }}
                </p>

                <div class="hidden space-y-3">
                    <div
                        v-for="p in result.persons"
                        :key="p.name"
                        class="pane box-secondary rounded border p-3"
                    >
                        <div class="flex items-baseline justify-between">
                            <span
                                class="label-primary font-sans text-base font-semibold"
                            >
                                {{ p.name }}
                            </span>
                            <span class="label-secondary text-lg font-bold">
                                ${{ fmt(p.total) }}
                            </span>
                        </div>
                        <p class="label-secondary mt-1 text-xs opacity-70">
                            {{ p.breakdown }}
                        </p>
                        <div
                            class="label-secondary mt-1 flex gap-4 text-xs opacity-60"
                        >
                            <span>Fixed: ${{ fmt(p.fixedShare) }}</span>
                            <span>Variable: ${{ fmt(p.variableShare) }}</span>
                        </div>
                    </div>
                </div>
                <!-- Unformated copy friendly format -->
                <div class="pane box-primary mt-4 rounded border p-4">
                    Fixed charge: {{ fmt(fixedCharge!) }} × 1.15 =
                    {{ fmt(result.fixedWithGst) }}<br />
                    Variable charge: {{ fmt(variableCharge!) }} × 1.15 =
                    {{ fmt(result.variableWithGst) }}<br />
                    Variable charge / day = {{ fmt(result.variableWithGst) }} ÷
                    {{ result.totalDays }} = {{ fmt(result.dailyRate) }}<br />
                    Total (inc. GST): {{ fmt(result.grandTotal) }}
                    <br />
                    <br />
                    <template v-for="p in result.persons" :key="p.name">
                        {{ p.name }}: {{ p.days }} /
                        {{ result.totalDays }} days,
                        {{ p.breakdown }}
                        <br />
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>
