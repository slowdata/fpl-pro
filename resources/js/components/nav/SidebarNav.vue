<script setup>
import { Link, usePage } from '@inertiajs/vue3'

const items = [
    { label: 'Home', href: '/' },
    { label: 'Dashboard', href: '/dashboard' },
    { label: 'Sugestões', href: '/suggest' },
]

const page = usePage()
const isActive = (href) => (href === '/' ? page.url === '/' : page.url.startsWith(href))
</script>

<template>
    <nav class="flex-1">
        <ul class="space-y-1">
            <li v-for="it in items" :key="it.href">
                <Link :href="it.href" :class="[
                    'block px-3 py-2 rounded-lg transition',
                    isActive(it.href)
                        ? 'bg-muted text-foreground font-medium'
                        : 'text-muted-foreground hover:bg-muted'
                ]">
                {{ it.label }}
                </Link>
            </li>
        </ul>
    </nav>
</template>
