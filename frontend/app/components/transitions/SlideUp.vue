<template>
    <Transition
        enter-from-class="opacity-0"
        enter-active-class="transition-all duration-250"
        enter-to-class="opacity-100"
        leave-from-class="opacity-100"
        leave-active-class="transition-all duration-250"
        leave-to-class="opacity-0"
    >
        <slot />
    </Transition>
</template>
