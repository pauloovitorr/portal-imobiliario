<script setup lang="ts">
import { ChevronRight } from "@lucide/vue";

const rota = useRoute();
</script>

<template>
  <div class="area-cliente">
    <PublicNavBar />
    <div class="estrutura-conta">
      <ContaMenu />
      <main class="conteudo-conta">
        <p class="caminho-conta">Minha conta <ChevronRight :size="14" aria-hidden="true" /> {{ rota.meta.title }}</p>
        <h1>{{ rota.meta.title }}</h1>
        <slot />
      </main>
    </div>
  </div>
</template>

<style scoped>
.area-cliente {
  height: 100dvh;
  display: grid;
  grid-template-rows: auto minmax(0, 1fr);
  background: var(--bg-surface);
}
.estrutura-conta {
  display: grid;
  grid-template-columns: 250px minmax(0, 1fr);
  min-height: 0;
}
.conteudo-conta {
  min-width: 0;
  min-height: 0;
  overflow-y: auto;
  padding: var(--padding-2xl) var(--padding-3xl);
}
.caminho-conta { display: flex; align-items: center; gap: var(--padding-xs); color: var(--text-muted); font-size: var(--text-sm); }
h1 { font: var(--font-semibold) var(--text-3xl)/var(--leading-tight) var(--font-secondary); color: var(--color-neutral-900); margin: var(--padding-xl) 0; }
@media (min-width: 769px) and (max-width: 900px) {
  .estrutura-conta { grid-template-columns: 212px minmax(0, 1fr); }
  .conteudo-conta { padding-inline: var(--padding-xl); }
}
@media (max-width: 768px) {
  .area-cliente { display: block; height: auto; min-height: 100dvh; }
  .estrutura-conta { display: block; }
  .conteudo-conta { overflow: visible; padding: var(--padding-xl) var(--padding-md); }
  h1 { margin: var(--padding-md) 0; }
}
</style>
