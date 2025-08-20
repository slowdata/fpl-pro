<script setup>
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card'
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3'
</script>

<template>
  <AppLayout title="Home">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
      <Card>
        <CardHeader>
          <CardTitle>📊 Dashboard</CardTitle>
        </CardHeader>
        <CardContent>
          <p class="text-sm text-muted-foreground mb-2">Resumo do teu XI e capitão.</p>
          <Link href="/dashboard" class="text-primary hover:underline">Abrir →</Link>
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle>✨ Sugestões XI</CardTitle>
        </CardHeader>
        <CardContent>
          <p class="text-sm text-muted-foreground mb-2">Melhor XI para a jornada.</p>
          <Link href="/suggest" class="text-primary hover:underline">Ver equipa →</Link>
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle>👟 Jogadores</CardTitle>
        </CardHeader>
        <CardContent>
          <p class="text-sm text-muted-foreground mb-2">Pesquisa e compara.</p>
          <Link href="/players" class="text-primary hover:underline">Explorar →</Link>
        </CardContent>
      </Card>
      <Card>
        <CardHeader>
          <CardTitle>🗓️ Calendário</CardTitle>
        </CardHeader>
        <CardContent>
          <p class="text-sm text-muted-foreground mb-2">Consulta fixtures e planeia.</p>
          <Link href="/fixtures" class="text-primary hover:underline">Ver calendário →</Link>
        </CardContent>
      </Card>
    </div>
  </AppLayout>
</template>
