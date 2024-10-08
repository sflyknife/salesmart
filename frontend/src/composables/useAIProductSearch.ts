import dayjs from 'dayjs'
import type { AISearchTag } from '~/types/searchTag'
import { useAiQuery } from '~~/graphql/queries/ai-query.hook'
interface ProductSearchCriteria {
    suggestedProducts?: string[]
    minPriceInCents?: number
    maxPriceInCent?: number
    sortField?: string
    sortAsc?: boolean
    onSale?: boolean
    inStock?: boolean
    categories?: string[]
    startTimestamp?: number
    endTimestamp?: number
}

export const useAIProductSearch = () => {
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
            'Try to figure out what products the customer wants from the input >>>' +
            input +
            '<<< Only fill the fields if necessary. Use singular for suggestedProducts' +
            'Sortable fields are title, price, sells, stock.' +
            'Only ouput a JSON string with a format of { suggestedProducts?: string[], minPriceInCents?: number, maxPriceInCent?: number, sortBy?: string, sortAsc?: boolean, onSale?: boolean, inStock?: boolean, categories?: string[], startTimestamp?: number, endTimestamp?: number  }.'

        aiPrompt.value = prompt
        resume()
    }

    const results = computed<ProductSearchCriteria | null>(() => {
        const response = data.value?.aiQuery.response
        if (!response) {
            return null
        }
        const obj = JSON.parse(response) as ProductSearchCriteria
        return obj
    })

    watch(results, (criteria) => {
        if (!criteria) {
            tags.value = []
            return
        }

        const newTags: AISearchTag[] = []
        if (criteria.suggestedProducts) {
            criteria.suggestedProducts.forEach((keyword) => {
                newTags.push({
                    type: 'suggestedProducts',
                    value: keyword,
                    label: keyword,
                })
            })
        }
        if (criteria.minPriceInCents) {
            newTags.push({
                type: 'minPriceInCents',
                value: criteria.minPriceInCents.toString(),
                label: 'Min Price ' + formatCurrency(criteria.minPriceInCents),
            })
        }
        if (criteria.maxPriceInCent) {
            newTags.push({
                type: 'maxPriceInCent',
                value: criteria.maxPriceInCent.toString(),
                label: 'Max Price ' + formatCurrency(criteria.maxPriceInCent),
            })
        }
        if (criteria.sortField) {
            newTags.push({
                type: 'sortField',
                value: criteria.sortField,
                label: 'Sort By ' + criteria.sortField,
            })
        }

        if (criteria.onSale) {
            newTags.push({
                type: 'onSale',
                value: 'true',
                label: 'On Sale',
            })
        }

        if (criteria.inStock) {
            newTags.push({
                type: 'inStock',
                value: 'true',
                label: 'In Stock',
            })
        }

        if (criteria.categories) {
            criteria.categories.forEach((category) => {
                newTags.push({
                    type: 'categories',
                    value: category,
                    label: category,
                })
            })
        }

        if (criteria.startTimestamp) {
            newTags.push({
                type: 'startTimestamp',
                value: criteria.startTimestamp.toString(),
                label:
                    'Start Date ' +
                    dayjs(
                        criteria.startTimestamp < 1000000000000
                            ? criteria.startTimestamp * 1000
                            : criteria.startTimestamp,
                    ).format('ll'),
            })
        }

        if (criteria.endTimestamp) {
            newTags.push({
                type: 'endTimestamp',
                value: criteria.endTimestamp.toString(),
                label:
                    'End Date ' +
                    dayjs(
                        criteria.endTimestamp < 1000000000000
                            ? criteria.endTimestamp * 1000
                            : criteria.endTimestamp,
                    ).format('ll'),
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
