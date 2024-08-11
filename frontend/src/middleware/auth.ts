export default defineNuxtRouteMiddleware(() => {
    // const authState = useState<boolean>('auth')
    const accessToken = useCookie('access_token')
    if (!accessToken.value) {
        return navigateTo('/login')
    }
})
