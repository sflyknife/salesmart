import { defineStore } from 'pinia'
import { useMeQuery } from '~~/graphql/queries/me.hook'
import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

export const useUserStore = defineStore('user-store', () => {
    const user = shallowRef<UserFragment | null>(null)
    const authState = useState<boolean>('auth', () => shallowRef(false))
    const accessToken = useCookie<string | null>('access_token')

    const { executeQuery, data: userData } = useMeQuery({
        variables: {},
        requestPolicy: 'cache-first',
        pause: true,
    })

    const setUser = (newUser: UserFragment | null) => {
        user.value = newUser
        authState.value = Boolean(newUser)
    }

    if (!user.value && accessToken.value) {
        const token = jwtDecode(accessToken.value)
        if (!token || token.exp < Date.now() / 1000) {
            accessToken.value = ''
        } else {
            executeQuery()
        }
    }

    watch(
        userData,
        (newData) => {
            if (newData?.me) {
                setUser(newData.me)
            }
        },
        {
            immediate: true,
        },
    )

    const readonlyUser = computed(() => user.value)

    return {
        user: readonlyUser,
        setUser,
        accessToken,
    }
})
