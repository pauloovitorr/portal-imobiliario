<script setup lang="ts">
import { Bell, BellRing, ChevronDown, Heart, History, HousePlus, LogOut, SlidersHorizontal, UserRound } from "@lucide/vue";

const aberto = ref(false);
const botaoMenu = ref<HTMLButtonElement | null>(null);
const rota = useRoute();
const conta = useAuthStore();
const { $swal } = useNuxtApp();
watch(() => rota.path, () => { aberto.value = false; });

function fecharComEscape() {
  if (!aberto.value) return;
  aberto.value = false;
  botaoMenu.value?.focus();
}

async function sair() {
  if (conta.saindo) return;

  try {
    await conta.logout();
  } catch {
    await $swal.fire({
      icon: "error",
      title: "Não foi possível sair",
      text: "Tente novamente em alguns instantes.",
    });
    return;
  }

  await navigateTo("/");
}

const grupos = [
  { titulo: "", itens: [
    { nome: "Meus dados", pagina: "meus-dados", icone: UserRound },
  ] },
  { titulo: "Buscando imóveis", itens: [
    { nome: "Favoritos", pagina: "favoritos", icone: Heart },
    { nome: "Alertas de anúncios", pagina: "alertas-de-anuncios", icone: BellRing },
    { nome: "Histórico de busca", pagina: "historico-de-busca", icone: History },
    { nome: "Notificações", pagina: "notificacoes", icone: Bell },
    { nome: "Preferências de busca", pagina: "preferencias-de-busca", icone: SlidersHorizontal },
  ] },
];
</script>

<template>
  <nav class="menu-conta" aria-label="Menu da conta" @keydown.esc="fecharComEscape">
    <button ref="botaoMenu" class="abrir-menu" type="button" :aria-expanded="aberto" aria-controls="secoes-conta" @click="aberto = !aberto">
      Menu da conta <ChevronDown :size="18" aria-hidden="true" />
    </button>
    <div id="secoes-conta" class="secoes" :class="{ aberto }">
      <div v-for="grupo in grupos" :key="grupo.titulo" class="grupo">
        <p v-if="grupo.titulo">{{ grupo.titulo }}</p>
        <NuxtLink v-for="item in grupo.itens" :key="item.pagina" class="opcao" :to="'/infos-usuario/' + item.pagina" @click="aberto = false">
          <span class="icone-opcao"><component :is="item.icone" :size="18" :stroke-width="1.75" aria-hidden="true" /></span>
          {{ item.nome }}
        </NuxtLink>
      </div>
      <div class="grupo">
        <p>Anunciando imóveis</p>
        <NuxtLink to="/infos-usuario/anunciar-imovel" class="opcao" @click="aberto = false">
          <span class="icone-opcao"><HousePlus :size="18" :stroke-width="1.75" aria-hidden="true" /></span>
          Anuncie seu imóvel
        </NuxtLink>
        <button type="button" class="opcao" :disabled="conta.saindo" @click="sair">
          <span class="icone-opcao"><LogOut :size="18" :stroke-width="1.75" aria-hidden="true" /></span>
          {{ conta.saindo ? "Saindo…" : "Sair" }}
        </button>
      </div>
    </div>
  </nav>
</template>

<style scoped>
.menu-conta {
  min-height: 0;
  overflow-y: auto;
  background: var(--bg-surface);
  border-inline-end: var(--admin-border);
}
.grupo {
  display: grid;
  gap: var(--padding-3xs);
  padding: var(--padding-md) var(--padding-sm);
}
.grupo + .grupo { border-top: var(--admin-border); }
.grupo p {
  padding: 0 var(--padding-xs) var(--padding-xs);
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--text-muted);
}
.opcao, .abrir-menu {
  display: flex;
  align-items: center;
  gap: var(--padding-xs);
  min-height: 44px;
  padding: var(--padding-3xs) var(--padding-xs);
  border: 0;
  border-radius: var(--radius-md);
  background: transparent;
  color: var(--text-main);
  font: inherit;
  text-align: start;
  text-decoration: none;
  cursor: pointer;
}
.icone-opcao {
  display: grid;
  place-items: center;
  flex: 0 0 var(--padding-2xl);
  height: var(--padding-2xl);
  border-radius: var(--radius-full);
}
.opcao:not(:disabled):hover { background: var(--bg-app); }
.opcao[aria-current="page"] {
  color: var(--color-accent-600);
  font-weight: var(--font-semibold);
}
.opcao[aria-current="page"] .icone-opcao {
  background: var(--color-accent-600);
  color: var(--bg-surface);
}
.opcao:focus-visible, .abrir-menu:focus-visible { outline: 2px solid var(--color-accent-500); outline-offset: 2px; }
.opcao:disabled { color: var(--text-muted); cursor: default; }
.abrir-menu { display: none; }
@media (max-width: 768px) {
  .menu-conta { border-inline-end: 0; border-bottom: var(--admin-border); }
  .abrir-menu { display: flex; justify-content: space-between; width: 100%; padding-inline: var(--padding-md); cursor: pointer; }
  .abrir-menu svg { transition: transform var(--transition-fast); }
  .abrir-menu[aria-expanded="true"] svg { transform: rotate(180deg); }
  .secoes { display: none; }
  .secoes.aberto { display: block; border-top: var(--admin-border); }
}
</style>
