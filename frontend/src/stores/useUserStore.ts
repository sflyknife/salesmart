import { defineStore } from 'pinia'
import type { User } from '~~/graphql/types'
import { useMeQuery } from '~~/graphql/queries/me.hook'

export const useUserStore = defineStore('user-store', () => {
    const user = shallowRef<User | null>()
    const authState = useState<boolean>('auth', () => shallowRef(false))
    const accessToken = useCookie<string | null>('access_token')
    const { executeQuery } = useMeQuery({
        variables: {},
        pause: true,
    })

    if (!user.value && accessToken.value) {
        const token = jwtDecode(accessToken.value)
        if (!token || token.exp < Date.now() / 1000) {
            accessToken.value = ''
            return
        }
        executeQuery().then((resp) => {
            if (resp.data.value?.me) {
                user.value = resp.data.value.me
                authState.value = true
            }
        })
    }

    const setUser = (newUser: User | null) => {
        user.value = newUser
        authState.value = Boolean(newUser)
    }

    return {
        user: computed(() => user.value),
        setUser,
        accessToken,
    }
})
