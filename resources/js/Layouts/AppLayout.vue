<script setup>
import { ref, onMounted } from 'vue'
import { Button } from '@/components/ui/button'

import SidebarNav from '@/components/nav/SidebarNav.vue'

defineProps({ title: { type: String, default: '' } })
const mobileOpen = ref(false)

const closeOnEscape = (e) => { if (e.key === 'Escape') mobileOpen.value = false }
onMounted(() => window.addEventListener('keydown', closeOnEscape))
</script>

<template>
  <div class="min-h-screen bg-background text-foreground">
    <div class="md:grid md:grid-cols-[240px_1fr]">
      <!-- Sidebar desktop -->
      <aside class="hidden md:flex sticky top-0 h-screen w-[240px] bg-card border-r">
        <div class="flex flex-col w-full">
          <div class="px-4 h-14 flex items-center text-lg font-semibold">PL Fantasy</div>
          <SidebarNav class="flex-1 px-2 py-3" />
          <div class="px-4 py-4 border-t">
            <Button variant="outline" class="w-full">⚙️ Settings</Button>
          </div>
        </div>
      </aside>

      <!-- Main -->
      <div class="flex min-h-screen flex-col">
        <!-- Topbar -->
        <header class="h-14 border-b flex items-center gap-3 px-4 md:px-6">
          <!-- Botão mobile -->
          <Button variant="outline" size="sm" class="md:hidden"
            @click="mobileOpen = true">Menu</Button>

          <div class="font-semibold truncate">{{ title }}</div>
          <div class="ml-auto flex items-center gap-2">
            <slot name="actions" />
          </div>
        </header>

        <!-- Drawer mobile -->
        <transition name="fade">
          <div v-if="mobileOpen" class="fixed inset-0 z-40 bg-black/40" @click="mobileOpen = false">
          </div>
        </transition>
        <transition name="slide">
          <aside v-if="mobileOpen"
            class="fixed z-50 top-0 left-0 h-full w-[260px] bg-card border-r shadow-lg md:hidden">
            <div class="px-4 h-14 flex items-center justify-between border-b">
              <div class="text-lg font-semibold">PL Fantasy</div>
              <Button size="sm" variant="ghost" @click="mobileOpen = false">Fechar</Button>
            </div>
            <SidebarNav class="px-2 py-3" />
          </aside>
        </transition>

        <!-- Conteúdo -->
        <main class="w-full max-w-7xl mx-auto p-3 sm:p-4 md:p-6 lg:p-8">
          <slot />
        </main>
      </div>
    </div>
  </div>
</template>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity .15s ease
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0
}

.slide-enter-active,
.slide-leave-active {
  transition: transform .2s ease
}

.slide-enter-from,
.slide-leave-to {
  transform: translateX(-100%)
}
</style>
