<script setup lang="ts">
import {
  ArrowUpRight, CalendarDays, ChartColumn, House, LayoutDashboard,
  LogOut, Menu, MessageCircle, Plus, Settings, Users, X,
} from "@lucide/vue";

const auth = useAuthStore();
const { $swal } = useNuxtApp();
const painel = ref<HTMLDialogElement | null>(null);
const opcoes = [
  { nome: "Mensagens", icone: MessageCircle },
  { nome: "Agenda", icone: CalendarDays },
  { nome: "Relatórios", icone: ChartColumn },
  { nome: "Ajustes", icone: Settings },
];

// Fecho o diálogo ao voltar para a lateral, inclusive ao girar o tablet.
const tablet = ref<MediaQueryList>();
function fechar() {
  painel.value?.close();
}

onMounted(() => {
  tablet.value = window.matchMedia("(min-width: 769px)");
  tablet.value.addEventListener("change", fechar);
});
onBeforeUnmount(() => tablet.value?.removeEventListener("change", fechar));

let inicioArraste = 0;
function iniciarArraste(evento: PointerEvent) {
  inicioArraste = evento.clientY;
  (evento.currentTarget as HTMLElement).setPointerCapture(evento.pointerId);
}

function finalizarArraste(evento: PointerEvent) {
  if (evento.clientY - inicioArraste > 48) fechar();
}

async function sair() {
  if (auth.saindo) return;
  try {
    await auth.logout();
  } catch {
    fechar();
    await $swal.fire({
      icon: "error",
      title: "Não foi possível sair",
      text: "Tente novamente em alguns instantes.",
    });
    return;
  }
  fechar();
  await navigateTo("/");
}
</script>

<template>
  <nav class="menu-mobile" aria-label="Menu do anunciante">
    <NuxtLink to="/admin/inicial">
      <LayoutDashboard /> Início
    </NuxtLink>
    <button disabled><House /> Imóveis</button>
    <button class="novo" disabled>
      <span><Plus /></span> Novo
    </button>
    <button disabled><Users /> Clientes</button>
    <button aria-haspopup="dialog" @click="painel?.showModal()">
      <Menu /> Mais
    </button>
  </nav>

  <dialog ref="painel" aria-labelledby="titulo-mais" @click.self="fechar">
    <div class="opcoes">
      <div class="alca" aria-hidden="true"
        @pointerdown="iniciarArraste" @pointerup="finalizarArraste"></div>
      <header>
        <h2 id="titulo-mais">Mais opções</h2>
        <button aria-label="Fechar" @click="fechar"><X /></button>
      </header>
      <button v-for="item in opcoes" :key="item.nome" disabled>
        <component :is="item.icone" /> {{ item.nome }}
      </button>
      <NuxtLink to="/" @click="fechar"><ArrowUpRight /> Visualizar portal</NuxtLink>
      <button v-if="auth.isAuthenticated" class="sair" :disabled="auth.saindo" @click="sair">
        <LogOut /> {{ auth.saindo ? "Saindo…" : "Sair" }}
      </button>
    </div>
  </dialog>
</template>

<style scoped>
.menu-mobile {
  display: none;
}

@media (max-width: 768px) {
  .menu-mobile {
    position: fixed;
    z-index: var(--z-fixed);
    bottom: var(--admin-nav-bottom);
    inset-inline: var(--padding-md);
    margin-inline: auto;
    max-width: 480px;
    height: var(--admin-nav-height);
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    align-items: center;
    padding-inline: var(--padding-2xs);
    background: var(--admin-glass);
    backdrop-filter: var(--admin-blur);
    border: var(--admin-border);
    border-radius: 32px;
    box-shadow: 0 6px 24px rgb(31 23 26 / 12%);
  }
}

button, a {
  display: flex;
  align-items: center;
  color: var(--color-neutral-600);
  font: inherit;
  text-decoration: none;
  min-height: var(--admin-control-size);
  border: 0;
  background: transparent;
  border-radius: var(--radius-md);
}

button:enabled, a {
  cursor: pointer;
}

:is(button, a):focus-visible {
  outline: 2px solid var(--color-accent-500);
}

svg {
  width: 22px;
  height: 22px;
  stroke-width: 1.75;
}

.menu-mobile > * {
  flex-direction: column;
  justify-content: center;
  gap: var(--padding-3xs);
  font-size: var(--text-xs);
  font-weight: var(--font-medium);
}

.menu-mobile [aria-current], .novo, .sair {
  color: var(--color-accent-500);
  font-weight: var(--font-semibold);
}

.novo span {
  display: grid;
  place-items: center;
  width: 44px;
  height: 44px;
  margin-top: -22px;
  border-radius: var(--radius-full);
  background: var(--color-accent-500);
  color: white;
  box-shadow: var(--shadow-accent-sm);
}

dialog {
  position: fixed;
  inset: auto 0 0;
  margin: 0 auto;
  width: min(100%, 520px);
  max-width: 100%;
  max-height: 90dvh;
  padding: 0;
  border: 0;
  border-radius: var(--radius-xl) var(--radius-xl) 0 0;
  overscroll-behavior: contain;
  background: var(--bg-surface);
  color: var(--text-main);
}

dialog::backdrop {
  background: rgb(31 23 26 / 32%);
  backdrop-filter: blur(4px);
}

.opcoes {
  padding: 0 var(--padding-lg) var(--admin-nav-bottom);
}

.alca {
  display: grid;
  place-items: center;
  height: 32px;
  touch-action: none;
}

.alca::before {
  content: "";
  width: 40px;
  height: 4px;
  background: var(--color-neutral-300);
  border-radius: var(--radius-full);
}

header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: var(--padding-xs);
}

h2 {
  font-size: var(--text-xl);
  letter-spacing: var(--admin-title-spacing);
}

header button {
  width: var(--admin-control-size);
  justify-content: center;
  border-radius: var(--radius-full);
  background: var(--admin-bg-icon);
}

.opcoes > :is(button, a) {
  width: 100%;
  gap: var(--padding-sm);
  padding: var(--padding-sm) 0;
}

.sair {
  border-top: var(--admin-border);
  border-radius: 0;
}

@media (prefers-reduced-motion: no-preference) {
  dialog[open] {
    animation: abrir var(--admin-entry-transition);
  }

  @keyframes abrir {
    from { transform: translateY(100%); }
  }
}
</style>