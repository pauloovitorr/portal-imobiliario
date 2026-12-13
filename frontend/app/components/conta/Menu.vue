<script setup lang="ts">
import { Bell, BellRing, ChevronDown, Heart, History, HousePlus, LogOut, SlidersHorizontal, UserRound } from "@lucide/vue";

const aberto = ref(false);
const rota = useRoute();
const conta = useAuthStore();
const { $swal } = useNuxtApp();
watch(() => rota.path, () => { aberto.value = false; });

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
  <nav class="menu-conta" aria-label="Menu da conta" @keydown.esc="aberto = false">
    <button class="abrir-menu" type="button" :aria-expanded="aberto" aria-controls="secoes-conta" @click="aberto = !aberto">
      Menu da conta <ChevronDown :size="18" aria-hidden="true" />
    </button>
    <div id="secoes-conta" class="secoes" :class="{ aberto }">
      <div v-for="grupo in grupos" :key="grupo.titulo" class="grupo">
        <p v-if="grupo.titulo">{{ grupo.titulo }}</p>
        <NuxtLink v-for="item in grupo.itens" :key="item.pagina" class="opcao" :to="'/infos-usuario/' + item.pagina" @click="aberto = false">
          <component :is="item.icone" :size="18" aria-hidden="true" />{{ item.nome }}
        </NuxtLink>
      </div>
      <div class="grupo">
        <p>Anunciando imóveis</p>
        <button type="button" class="opcao" disabled><HousePlus :size="18" aria-hidden="true" />Anuncie seu imóvel</button>
        <button type="button" class="opcao" :disabled="conta.saindo" @click="sair">
          <LogOut :size="18" aria-hidden="true" />{{ conta.saindo ? "Saindo…" : "Sair" }}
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
.grupo { padding: var(--padding-md) var(--padding-xs); }
.grupo + .grupo { border-top: var(--admin-border); }
.grupo p { padding: 0 var(--padding-sm) var(--padding-xs); font-size: var(--text-sm); font-weight: var(--font-semibold); color: var(--text-muted); }
.opcao, .abrir-menu { display: flex; align-items: center; gap: var(--padding-sm); min-height: 44px; padding: var(--padding-xs) var(--padding-sm); border: 0; border-radius: var(--radius-sm); background: transparent; color: var(--text-main); font: inherit; text-decoration: none; }
.opcao:hover { background: var(--bg-app); }
.opcao.router-link-exact-active { background: var(--color-focus-ring); color: var(--color-accent-600); font-weight: var(--font-semibold); box-shadow: inset 3px 0 var(--color-accent-500); }
.opcao:focus-visible, .abrir-menu:focus-visible { outline: 2px solid var(--color-accent-500); outline-offset: 2px; }
.opcao:disabled { color: var(--text-muted); }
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
