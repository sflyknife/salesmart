<template>
    <TransitionGroup
        enter-from-class="opacity-0 grid grid-rows-[0fr] transition-all overflow-hidden"
        enter-to-class="opacity-100 grid grid-rows-[1fr] transition-all overflow-hidden"
        leave-from-class="opacity-100 grid grid-rows-[1fr] transition-all overflow-hidden"
        leave-to-class="opacity-0 grid grid-rows-[0fr] transition-all overflow-hidden"
    >
        <slot />
    </TransitionGroup>
</template>
