<template>
    <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-gray-100">
            <slot />
        </h1>
        <p v-if="$slots.description" class="text-gray-600 dark:text-gray-400 mt-1">
            <slot name="description" />
        </p>
    </div>
</template>
