<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    gw: Number,
    xi: Array,
    captain: String,
    vice: String,
})

</script>

<template>
    <AppLayout title="Sugestões">
            <div class="p-6">
                <h1 class="text-2xl font-bold">Sugestão para GW {{ gw }}</h1>
                <div class="my-4">
                    <p><strong>Capitão:</strong> {{ captain }}</p>
                    <p><strong>Vice:</strong> {{ vice }}</p>
                </div>
                <div class="grid md:grid-cols-3 gap-4">
                    <div v-for="p in xi" :key="p.name" class="p-4 border rounded shadow">
                        <div class="font-semibold">{{ p.name }}</div>
                        <div class="text-sm text-gray-600">{{ p.position }} · £{{ p.price }}
                        </div>
                        <div class="text-sm mt-1">XP: {{ p.xp }}</div>
                        <div class="text-xs text-gray-500">{{ p.fixture || '—' }}</div>
                    </div>
                </div>
            </div>
    </AppLayout>
</template>
