<template>
    <TransitionGroup
        enter-from-class="opacity-0 -translate-y-full"
        enter-active-class="transition-all duration-250"
        enter-to-class="opacity-100 translate-y-0"
        leave-from-class="opacity-100"
        leave-active-class="transition-all duration-250"
        leave-to-class="opacity-0 translate-y-full"
    >
        <slot />
    </TransitionGroup>
</template>
