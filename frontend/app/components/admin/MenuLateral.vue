<script setup lang="ts">
import {
  CalendarDays, ChartColumn, House, LayoutDashboard, MessageCircle, Settings, Users,
} from "@lucide/vue";

const opcoes = [
  { nome: "Início", icone: LayoutDashboard, atual: true },
  { nome: "Imóveis", icone: House },
  { nome: "Clientes", icone: Users },
  { nome: "Mensagens", icone: MessageCircle },
  { nome: "Agenda", icone: CalendarDays },
  { nome: "Relatórios", icone: ChartColumn },
  { nome: "Ajustes", icone: Settings },
];
</script>

<template>
  <nav aria-label="Menu do anunciante">
    <button
      v-for="opcao in opcoes"
      :key="opcao.nome"
      type="button"
      :aria-current="opcao.atual ? 'page' : undefined"
      disabled
    >
      <span class="admin-superficie"><component :is="opcao.icone" :size="19" :stroke-width="1.75" /></span>
      {{ opcao.nome }}
    </button>
  </nav>
</template>

<style scoped>
nav, button {
  display: flex;
  flex-direction: column;
  align-items: center;
}

nav {
  gap: var(--padding-md);
  padding-block: var(--padding-md);
}

button {
  border: none;
  background: transparent;
  gap: var(--padding-3xs);
  font-family: inherit;
  font-size: var(--text-xs);
  font-weight: var(--font-medium);
  line-height: 1.4;
  color: var(--color-neutral-600);
}

button:last-child {
  margin-top: auto;
}

span {
  display: grid;
  place-items: center;
  width: var(--admin-control-size);
  height: var(--admin-control-size);
  border-radius: var(--radius-full);
  color: var(--color-neutral-900);
}

[aria-current] {
  color: var(--color-accent-500);
  font-weight: var(--font-semibold);
}

[aria-current] span {
  background: var(--color-accent-600);
  border-color: transparent;
  color: white;
}

@media (max-width: 1024px), (max-height: 760px) {
  nav {
    gap: var(--padding-xs);
  }
}

@media (hover: hover) and (prefers-reduced-motion: no-preference) {
  span {
    transition: transform var(--transition-fast), border-color var(--transition-fast);
  }

  button:hover span {
    transform: translateY(var(--admin-hover-lift));
    border-color: var(--color-neutral-300);
  }
}
</style>
