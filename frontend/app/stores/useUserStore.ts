import { defineStore } from 'pinia'
import { useMeQuery } from '~~/graphql/queries/me.hook'
import type { UserFragment } from '~~/graphql/fragments/user-fragment.hook'

export const useUserStore = defineStore('user-store', () => {
    const user = shallowRef<UserFragment | null>(null)
    const authState = useState<boolean>('auth', () => shallowRef(false))

    const { data: userData, executeQuery } = useMeQuery({
        variables: {},
        requestPolicy: 'cache-first',
        pause: true,
    })

    const setUser = (newUser: UserFragment | null) => {
        user.value = newUser
        authState.value = Boolean(newUser)
    }

    watch(userData, (newData) => {
        if (newData?.me) {
            console.log('me data changed')
            setUser(newData.me)
        }
    })

    const readonlyUser = computed(() => user.value)

    const logout = () => {
        removeRefreshToken()
        removeAccessToken()
        setUser(null)
    }

    const refreshUser = async () => {
        await executeQuery({
            requestPolicy: 'network-only',
        }).then((resp) => {
            if (resp.data.value?.me) {
                setUser(resp.data.value.me)
            } else {
                setUser(null)
            }
        })
    }

    return {
        user: readonlyUser,
        setUser,
        logout,
        refreshUser,
    }
})
