interface JwtPayload {
    exp: number
}

export const jwtDecode = (token?: string | null): JwtPayload | null => {
    if (!token) {
        return null
    }

    const [_, payload] = token.split('.')
    try {
        const json = decodeBase64(payload)
        return JSON.parse(json) as JwtPayload
    } catch (e) {
        return null
    }
}
