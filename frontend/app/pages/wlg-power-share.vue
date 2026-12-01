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
        totalDays: number
        totalPersonDays: number
        persons: PersonResult[]
        grandTotal: number
    }

    const result = ref<CalcResult | null>(null)
    const error = ref<string | null>(null)

    const fmt = (val: number) => formatCurrency(val * 100)

    const toFiniteNumber = (value: unknown): number | null => {
        if (value === null || value === '') return null

        const number = Number(value)
        return Number.isFinite(number) ? number : null
    }

    const calculate = () => {
        const D = toFiniteNumber(billingDays.value)
        const fc = toFiniteNumber(fixedCharge.value)
        const vc = toFiniteNumber(variableCharge.value)

        result.value = null
        error.value = null

        if (D === null || fc === null || vc === null) {
            error.value = 'Enter the billing days and both charge amounts.'
            return
        }

        if (D <= 0) {
            error.value = 'Billing days must be greater than zero.'
            return
        }

        if (fc < 0 || vc < 0) {
            error.value = 'Charge amounts cannot be negative.'
            return
        }

        const normalizedPersons = persons.value.map((p) => ({
            name: p.name.trim(),
            days: toFiniteNumber(p.days),
        }))

        if (normalizedPersons.some((p) => !p.name || p.days === null)) {
            error.value = 'Enter a name and days using power for every person.'
            return
        }

        const validPersons = normalizedPersons as Array<{
            name: string
            days: number
        }>

        if (
            new Set(validPersons.map((p) => p.name.toLocaleLowerCase()))
                .size !== validPersons.length
        ) {
            error.value = 'Each person must have a unique name.'
            return
        }

        if (validPersons.some((p) => p.days < 0 || p.days > D)) {
            error.value = `Days using power must be between 0 and ${D}.`
            return
        }

        const totalPersonDays = validPersons.reduce(
            (total, p) => total + p.days,
            0,
        )

        if (totalPersonDays <= 0) {
            error.value =
                'At least one person must have days using power greater than zero.'
            return
        }

        const n = validPersons.length
        const fixedWithGst = fc * (1 + GST_RATE)
        const variableWithGst = vc * (1 + GST_RATE)
        const fixedPerPerson = fixedWithGst / n

        const personResults: PersonResult[] = validPersons.map((p) => {
            const varShare = variableWithGst * (p.days / totalPersonDays)
            const total = fixedPerPerson + varShare
            const breakdown =
                `${fmt(fixedWithGst)} / ${n}` +
                ` + (${fmt(variableWithGst)} × ${p.days} / ${totalPersonDays})` +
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
            totalDays: D,
            totalPersonDays,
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
                    Fixed charges are split evenly. Variable charges are split
                    by each person's days using power.
                </p>
            </div>

            <ButtonsBase class="w-full" @click="calculate">
                Calculate Split
            </ButtonsBase>
            <p v-if="error" class="mt-2 text-sm text-red-500">
                {{ error }}
            </p>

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
                        Total portions:
                        <strong>{{ fmt(result.totalPersonDays) }}</strong>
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
                    / {{ fmt(result.totalPersonDays) }} total portions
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
                    Total portions:
                    {{ result.persons.map((p) => p.days).join(' + ') }} =
                    {{ result.totalPersonDays }}<br />
                    Variable charge per portion:
                    {{ fmt(result.variableWithGst) }} ÷
                    {{ result.totalPersonDays }} =
                    {{ fmt(result.variableWithGst / result.totalPersonDays) }}
                    <br />
                    <br />
                    <template v-for="p in result.persons" :key="p.name">
                        {{ p.name }}: {{ p.days }} days:
                        {{ p.breakdown }}
                        <br />
                    </template>
                    <br />
                    Total (inc. GST): {{ fmt(result.grandTotal) }}
                </div>
            </div>
        </div>
    </div>
</template>
