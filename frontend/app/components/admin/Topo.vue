<script setup lang="ts">
import { ArrowUpRight, Bell, Plus } from "@lucide/vue";

const auth = useAuthStore();
const nomes = computed(() => (auth.user?.name.trim() || "Paulo Vitor").split(/\s+/));
const iniciais = computed(() => {
  const [primeiro, ...sobrenomes] = nomes.value;
  return ((primeiro?.[0] ?? "") + (sobrenomes.at(-1)?.[0] ?? "")).toUpperCase();
});
</script>

<template>
  <header>
    <img src="/meulugar.png" width="140" alt="Meu Lugar" />
    <NuxtLink to="/">Visualizar portal <ArrowUpRight :size="16" /></NuxtLink>
    <button class="btn-primary" type="button" disabled>
      <Plus :size="18" /> Novo imóvel
    </button>
    <button class="notificacoes admin-superficie" type="button" aria-label="Notificações" disabled>
      <Bell :size="19" />
    </button>
    <div class="perfil admin-superficie">
      <span aria-hidden="true">{{ iniciais }}</span>
      <strong>{{ nomes[0] }}</strong>
    </div>
  </header>
</template>

<style scoped>
header, a, button, .perfil {
  display: flex;
  align-items: center;
  gap: var(--padding-xs);
}

header {
  padding: 0 var(--padding-md) 0 var(--padding-xl);
  gap: var(--padding-sm);
  font-size: var(--text-sm);
}

img {
  margin-right: auto;
}

a {
  padding: 0 var(--padding-sm);
  height: var(--admin-control-size);
  border-radius: var(--radius-full);
  color: var(--color-neutral-700);
  text-decoration: none;
  font-weight: var(--font-medium);
}

a:hover {
  background: var(--admin-bg-hover);
  color: var(--color-accent-500);
}

a:focus-visible {
  outline: 2px solid var(--color-accent-500);
  outline-offset: 2px;
}

button {
  font-family: inherit;
}

.btn-primary {
  border: none;
  height: var(--admin-control-size);
  font-size: var(--text-sm);
  border-radius: var(--radius-full);
  padding: 0 var(--padding-md);
  font-weight: var(--font-semibold);
  box-shadow: none;
}

.notificacoes, .perfil span {
  display: grid;
  place-items: center;
  width: var(--admin-control-size);
  height: var(--admin-control-size);
  border-radius: var(--radius-full);
  color: var(--text-main);
}

.perfil {
  height: var(--admin-control-size);
  padding: 0 var(--padding-md) 0 var(--padding-3xs);
  border-radius: var(--radius-full);
}

.perfil span {
  width: 32px;
  height: 32px;
  font-size: var(--text-xs);
  background: var(--color-accent-600);
  color: white;
  font-weight: var(--font-semibold);
}

strong {
  font-weight: var(--font-semibold);
  max-width: 14ch;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
}

@media (prefers-reduced-motion: no-preference) {
  a, a svg, .notificacoes, .btn-primary {
    transition: transform var(--transition-fast), background-color var(--transition-fast);
  }

  a:hover svg {
    transform: translate(2px, var(--admin-hover-lift));
  }

  a:active {
    transform: scale(0.97);
  }

  .notificacoes:hover, .btn-primary:hover {
    transform: translateY(var(--admin-hover-lift));
  }
}

@media (prefers-reduced-motion: reduce) {
  .btn-primary {
    transition: none;
  }
}
@media (max-width: 768px) {
  header {
    padding-inline: var(--padding-md);
    background: var(--admin-glass);
    backdrop-filter: var(--admin-blur);
    border-bottom: var(--admin-border);
  }

  a, .btn-primary, strong {
    display: none;
  }

  .perfil {
    padding: 0;
    border: none;
    box-shadow: none;
    height: auto;
  }

  .perfil span {
    width: 40px;
    height: 40px;
  }
}
</style>
