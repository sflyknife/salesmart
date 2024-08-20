<script setup lang="ts">
    import { mdiLoading } from '@mdi/js'
    import File from '../controls/File.vue'

    const props = defineProps<{
        imageSrc?: string
        imageAlt?: string
        uploading?: boolean
        buttonText?: string
        withButton?: boolean
        rounded?: boolean
        size?: 'sm' | 'md' | 'lg'
        variant?: 'primary' | 'secondary'
        error?: string | boolean
        borderless?: boolean
        fileFiledName?: string
    }>()
    const imagePath = ref<string | undefined>(props.imageSrc)
    const rawImage = ref(false)
    const formRef = ref<HTMLFormElement>()

    const emit = defineEmits<{
        'update:image': [File | null]
    }>()

    const onImageFileChange = (e: Event) => {
        const target = e.target as HTMLInputElement
        const file = target.files?.[0]
        if (!file) {
            imagePath.value = props.imageSrc
            rawImage.value = false
            emit('update:image', null)
            return
        }
        const reader = new FileReader()
        rawImage.value = true
        reader.onload = (e) => {
            imagePath.value = e.target?.result as string
        }
        reader.readAsDataURL(file)
        emit('update:image', file)
    }

    watch(
        () => props.imageSrc,
        (newVal) => {
            imagePath.value = newVal
            rawImage.value = false
            formRef.value?.reset()
            emit('update:image', null)
        },
    )
</script>
<template>
    <form ref="formRef" enctype="multipart/form-data" name="image-form">
        <div
            class="pane-secondary aspect-square max-w-96"
            :class="{
                relative: uploading,
                'rounded-lg': rounded,
            }"
        >
            <UploadedImage
                :src="imagePath"
                :alt="imageAlt"
                placeholder-size="xl"
                class="w-full h-full block"
                object-fit="cover"
                :rounded="rounded"
                :class="{
                    'flex items-center': !imagePath,
                }"
                :raw="rawImage"
            />
            <div
                v-if="uploading"
                class="absolute inset-0 flex items-center justify-center bg-primary-50/50 dark:bg-primary-500/20 rounded-lg text-6xl"
            >
                <SvgIcon
                    size="fit"
                    class="label-primary animate-spin"
                    :icon="mdiLoading"
                />
            </div>
        </div>
        <div
            class="mb-2 flex mt-4"
            :class="
                withButton
                    ? {
                          rounded: rounded,
                      }
                    : {
                          rounded: rounded,
                          'overflow-hidden': true,
                          border: !borderless,
                          'h-[2.5rem]': size === 'md' || !size,
                          'h-[2rem]': size === 'sm',
                          'h-[3rem]': size === 'lg',
                          'input-primary':
                              (variant === 'primary' || !variant) && !error,
                          'input-secondary': variant === 'secondary' && !error,
                      }
            "
        >
            <File
                :borderless="!withButton || borderless"
                class="w-full"
                :name="fileFiledName || 'file'"
                :class="{
                    'rounded-l': rounded,
                }"
                :variant="variant"
                :size="size"
                @change="onImageFileChange"
            />
            <div v-if="withButton">
                <ButtonsBase
                    type="submit"
                    :rounded="false"
                    :loading="uploading"
                    :disabled="!imagePath || !rawImage"
                    class="text-nowrap rounded-r"
                    :size="size"
                    >{{
                        buttonText || (imageSrc ? 'Update' : 'Upload')
                    }}</ButtonsBase
                >
            </div>
        </div>
    </form>
</template>
