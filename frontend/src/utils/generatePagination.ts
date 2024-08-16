export const generatePagination = (
    currentPage: number,
    totalPages: number,
    maxVisibleItems: number,
): (number | null)[] => {
    const pagination: (number | null)[] = []
    const halfVisible = Math.floor(maxVisibleItems / 2)

    let startPage = Math.max(1, currentPage - halfVisible)
    let endPage = Math.min(totalPages, currentPage + halfVisible)

    if (endPage - startPage + 1 < maxVisibleItems) {
        if (startPage === 1) {
            endPage = Math.min(totalPages, startPage + maxVisibleItems - 1)
        } else if (endPage === totalPages) {
            startPage = Math.max(1, endPage - maxVisibleItems + 1)
        }
    }

    if (startPage > 1) {
        pagination.push(1)
        if (startPage > 2) {
            pagination.push(null)
        }
    }

    for (let i = startPage; i <= endPage; i++) {
        pagination.push(i)
    }

    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            pagination.push(null)
        }
        pagination.push(totalPages)
    }
    console.log(
        'currentPage',
        currentPage,
        'totalPages',
        totalPages,
        'maxVisibleItems',
        maxVisibleItems,
        'pagination',
        pagination,
    )

    return pagination
}
