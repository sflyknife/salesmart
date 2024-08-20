import dayjs from 'dayjs'
import localizedFormat from 'dayjs/plugin/localizedFormat.js'

export default defineNuxtPlugin(() => {
    dayjs.extend(localizedFormat)
})
