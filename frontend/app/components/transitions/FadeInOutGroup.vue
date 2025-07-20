<template>
    <TransitionGroup
        enter-from-class="opacity-0"
        enter-active-class="transition duration-150"
        enter-to-class="opacity-100"
        leave-from-class="opacity-100"
        leave-active-class="transition duration-150"
        leave-to-class="opacity-0"
    >
        <slot />
    </TransitionGroup>
</template>
