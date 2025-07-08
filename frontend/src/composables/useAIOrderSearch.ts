import dayjs from 'dayjs'
import type { AISearchTag } from '~/types/searchTag'
import { useAiQuery } from '~~/graphql/queries/ai-query.hook'

interface OrderSearchCriteria {
    startTimestamp?: number
    endTimestamp?: number
    minTotalInCents?: number
    maxTotalInCents?: number
    status?: string[]
}

interface AIOutput {
    dateStart?: string
    dateEnd?: string
    minTotalInCents?: number
    maxTotalInCents?: number
    status?: string[]
}

export const useAIOrderSearch = () => {
    const aiPrompt = shallowRef('')
    const tags = shallowRef<AISearchTag[]>([])

    const { data, resume, fetching } = useAiQuery({
        variables: {
            prompt: aiPrompt,
            model: 'accurate',
        },
        requestPolicy: 'network-only',
        pause: computed(() => !aiPrompt.value),
    })

    const doSearch = (input: string) => {
        const prompt =
            'Try to figure out what orders are the user is looking for from the input >>>' +
            input +
            '<<< Only fill the fields if necessary. ' +
            `Now is ${new Date()}.` +
            `Supported status: ('pending', 'processing', 'dispatched', 'delivered', 'declined', 'cancelled').` +
            'ONLY output a unformated JSON string with a schema of { dateStart?: string, dateEnd?: string, minTotalInCents?: number, maxTotalInCents?: number, status?: string[] }. No explanation .'
        aiPrompt.value = prompt
        resume()
    }

    const results = computed<OrderSearchCriteria | null>(() => {
        const response = data.value?.aiQuery.response
        if (!response) {
            return null
        }
        try {
            const obj = JSON.parse(response) as AIOutput
            const result = {
                status: obj.status,
                minTotalInCents: obj.minTotalInCents,
                maxTotalInCents: obj.maxTotalInCents,
            } as OrderSearchCriteria

            if (obj.dateStart) {
                result.startTimestamp = dayjs(obj.dateStart).unix()
            }
            if (obj.dateEnd) {
                result.endTimestamp = dayjs(obj.dateEnd).unix()
            }

            return result
        } catch (e) {
            console.error(e)
            return null
        }
    })

    watch(results, (criteria) => {
        if (!criteria) {
            tags.value = []
            return
        }

        const newTags: AISearchTag[] = []
        if (criteria.minTotalInCents) {
            newTags.push({
                type: 'minTotalInCents',
                value: criteria.minTotalInCents.toString(),
                label: 'Min Total: ' + formatCurrency(criteria.minTotalInCents),
            })
        }

        if (criteria.maxTotalInCents) {
            newTags.push({
                type: 'maxTotalInCents',
                value: criteria.maxTotalInCents.toString(),
                label: 'Max Total: ' + formatCurrency(criteria.maxTotalInCents),
            })
        }

        if (criteria.startTimestamp) {
            const timestamp =
                criteria.startTimestamp < 1000000000000
                    ? criteria.startTimestamp * 1000
                    : criteria.startTimestamp
            newTags.push({
                type: 'startTimestamp',
                value: timestamp.toString(),
                label: 'Start Date ' + dayjs(timestamp).format('ll'),
            })
        }

        if (criteria.endTimestamp) {
            const timestamp =
                criteria.endTimestamp < 1000000000000
                    ? criteria.endTimestamp * 1000
                    : criteria.endTimestamp
            newTags.push({
                type: 'endTimestamp',
                value: timestamp.toString(),
                label: 'End Date ' + dayjs(timestamp).format('ll'),
            })
        }

        if (criteria.status) {
            criteria.status.forEach((status) => {
                newTags.push({
                    type: 'status',
                    value: status,
                    label: status,
                })
            })
        }
        tags.value = newTags
    })

    return {
        results,
        doSearch,
        tags,
        fetching,
    }
}
