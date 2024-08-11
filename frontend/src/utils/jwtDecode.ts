interface JwtPayload {
    exp: number
}

export const jwtDecode = (token: string): JwtPayload | null => {
    const [_, payload] = token.split('.')
    try {
        const json = import.meta.server
            ? Buffer.from(payload, 'base64').toString()
            : decodeURIComponent(atob(payload))
        return JSON.parse(json) as JwtPayload
    } catch (e) {
        return null
    }
}
