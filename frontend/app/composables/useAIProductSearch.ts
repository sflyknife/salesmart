import dayjs from 'dayjs'
import type { AISearchTag } from '~/types/searchTag'
import { useAiQuery } from '~~/graphql/queries/ai-query.hook'
import type { ProductSearchInput } from '~~/graphql/types'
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
    const productSearchInput = shallowRef<ProductSearchInput | null>(null)

    const { data, resume, fetching, error } = useAiQuery({
        variables: {
            prompt: aiPrompt,
            model: 'accurate',
        },
        requestPolicy: 'network-only',
        pause: computed(() => !aiPrompt.value),
    })

    const doSearch = (input: string) => {
        if (!input?.trim()) {
            tags.value = []
            return
        }
        const prompt =
            'Try to figure out what products the customer wants from the input >>>' +
            input +
            '<<< Only fill the fields if necessary. Use singular for suggestedProducts' +
            'Sortable fields are title, price, sells, stock.' +
            'Only ouput a unformated JSON string with a schema of { suggestedProducts?: string[], minPriceInCents?: number, maxPriceInCent?: number, sortBy?: string, sortAsc?: boolean, onSale?: boolean, inStock?: boolean, categories?: string[], startTimestamp?: number, endTimestamp?: number  }.'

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
            productSearchInput.value = null
            return
        }

        const newTags: AISearchTag[] = []
        const productSearchFilter: ProductSearchInput['filters'] = {}
        if (criteria.suggestedProducts) {
            criteria.suggestedProducts.forEach((keyword) => {
                newTags.push({
                    type: 'suggestedProducts',
                    value: keyword,
                    label: keyword,
                })
            })
            productSearchFilter.suggestedProducts = criteria.suggestedProducts
        }
        if (criteria.minPriceInCents) {
            newTags.push({
                type: 'minPriceInCents',
                value: criteria.minPriceInCents.toString(),
                label: 'Min Price ' + formatCurrency(criteria.minPriceInCents),
            })
            productSearchFilter.minPriceInCents = criteria.minPriceInCents
        }
        if (criteria.maxPriceInCent) {
            newTags.push({
                type: 'maxPriceInCent',
                value: criteria.maxPriceInCent.toString(),
                label: 'Max Price ' + formatCurrency(criteria.maxPriceInCent),
            })
            productSearchFilter.maxPriceInCents = criteria.maxPriceInCent
        }
        if (criteria.sortField) {
            newTags.push({
                type: 'sortField',
                value: criteria.sortField,
                label: 'Sort By ' + criteria.sortField,
            })
            productSearchFilter.sortBy = criteria.sortField
        }

        if (criteria.onSale) {
            newTags.push({
                type: 'onSale',
                value: 'true',
                label: 'On Sale',
            })
            productSearchFilter.onSale = criteria.onSale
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

            // productSearchFilter.categories = criteria.categories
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
        productSearchInput.value = {
            filters: productSearchFilter,
        }
    })

    return {
        results,
        doSearch,
        tags,
        fetching,
        productSearchInput,
        error,
    }
}
