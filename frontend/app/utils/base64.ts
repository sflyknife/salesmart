export const encodeBase64 = (str: string): string => {
    return import.meta.server ? Buffer.from(str).toString('base64') : btoa(str)
}

export const decodeBase64 = (str: string): string => {
    return import.meta.server
        ? Buffer.from(str, 'base64').toString()
        : atob(str)
}
