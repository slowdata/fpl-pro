<script setup>
import { ref, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import { Card, CardHeader, CardTitle, CardDescription, CardContent } from '@/components/ui/card'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip'
import { Select, SelectContent, SelectGroup, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select'
import { Input } from '@/components/ui/input'
import AppLayout from '@/Layouts/AppLayout.vue'
import PageHeader from '@/components/page/PageHeader.vue'
import PageContainer from '@/components/page/PageContainer.vue'

const props = defineProps({
    gw: Number,
    xi: Array,
    captain: Object,
    vice: Object
})

// UI helpers
const posColor = (pos) => {
    switch (pos) {
        case 'GK': return 'bg-emerald-600'
        case 'DEF': return 'bg-sky-600'
        case 'MID': return 'bg-amber-600'
        case 'FWD': return 'bg-rose-600'
        default: return 'bg-gray-500'
    }
}

const search = ref('')
const formation = ref('343')

const filteredXI = computed(() => {
    const q = search.value.trim().toLowerCase()
    const arr = q ? props.xi.filter(p => p.name.toLowerCase().includes(q)) : props.xi
    // ordena por XP desc
    return [...arr].sort((a, b) => b.xp - a.xp)
})

const refresh = () => router.visit(route('dashboard'), { preserveScroll: true, preserveState: false })
</script>

<template>
    <AppLayout title="Dashboard">
        <div class="p-6 space-y-6">
            <!-- Header -->
            <!-- no topo da tua Dashboard/Index.vue -->
            <div class="mb-4 md:mb-6">
                <div class="flex items-center gap-2 md:gap-3">
                    <h1 class="text-xl md:text-2xl font-semibold truncate">Fantasy Helper ·
                        Dashboard</h1>
                </div>

                <!-- controlos -->
                <div class="mt-3 flex flex-wrap items-center gap-2">
                    <!-- pesquisa -->
                    <input placeholder="Pesquisar jogador…"
                        class="h-9 w-full sm:w-64 rounded-md border bg-background px-3 text-sm" />
                    <!-- select formação -->
                    <div class="w-28">
                        <!-- o teu select shadcn-vue aqui -->
                    </div>
                    <button class="h-9 rounded-md border px-3 text-sm">Atualizar</button>
                </div>
            </div>

            <!-- Captain / Vice -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                <Card>
                    <CardHeader>
                        <CardTitle>Capitão</CardTitle>
                        <CardDescription>{{ captain?.fixture || '—' }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center gap-3">
                            <Badge class="bg-primary text-primary-foreground">C</Badge>
                            <div class="text-lg font-semibold">{{ captain?.name || '—' }}</div>
                            <div class="ml-auto text-sm text-muted-foreground">XP: {{
                                captain?.xp?.toFixed(2) || '0.00' }}</div>
                        </div>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Vice</CardTitle>
                        <CardDescription>{{ vice?.fixture || '—' }}</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="flex items-center gap-3">
                            <Badge class="bg-secondary text-secondary-foreground">V</Badge>
                            <div class="text-lg font-semibold">{{ vice?.name || '—' }}</div>
                            <div class="ml-auto text-sm text-muted-foreground">XP: {{
                                vice?.xp?.toFixed(2) || '0.00' }}</div>
                        </div>
                    </CardContent>
                </Card>
            </div>
            <!-- XI Sugerido -->
            <div class="mt-4 md:mt-6">
                <div class="text-base md:text-lg font-semibold">XI Sugerido</div>
                <p class="text-xs md:text-sm text-muted-foreground">Ordenado por XP · Tooltip mostra
                    o próximo adversário</p>

                <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4">
                    <div v-for="p in xi" :key="p.name" class="rounded-xl border bg-card p-3">
                        <div class="flex items-center gap-2">
                            <span
                                class="text-[10px] md:text-xs px-2 py-0.5 rounded-full bg-muted">{{
                                p.position }}</span>
                            <div class="font-medium truncate">{{ p.name }}</div>
                            <button
                                class="ml-auto text-[11px] underline decoration-dotted">Fixture</button>
                        </div>
                        <div class="mt-1 text-[12px] md:text-sm text-muted-foreground">
                            £{{ p.price.toFixed(1) }} · XP {{ p.xp.toFixed(2) }}
                        </div>
                        <div class="mt-2 h-2 rounded-full bg-muted overflow-hidden">
                            <div class="h-full bg-primary"
                                :style="{ width: Math.min(100, p.xp * 12) + '%' }"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
