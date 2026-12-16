<script setup lang="ts">
import {
  Bell,
  BellRing,
  ChevronDown,
  Heart,
  History,
  HousePlus,
  LogOut,
  SlidersHorizontal,
  UserRound,
} from "@lucide/vue";

defineProps<{ mobile?: boolean }>();
const emit = defineEmits<{ navegar: [] }>();

const authStore = useAuthStore();
const { $swal } = useNuxtApp();
// Uso um identificador por instância porque os dois menus podem estar no DOM.
const idPainel = useId();
const botaoPerfil = ref<HTMLButtonElement | null>(null);
const mouseSobrePerfil = ref(false);
const fixado = ref(false);
const perfilAberto = computed(() => mouseSobrePerfil.value || fixado.value);

function fecharPerfil() {
  fixado.value = false;
  mouseSobrePerfil.value = false;
}

function alternarPerfil() {
  if (fixado.value) return fecharPerfil();

  // Garanto o foco no botão para detectar quando a pessoa clicar fora.
  botaoPerfil.value?.focus();
  fixado.value = true;
}

function aoSairDoPerfil(evento: FocusEvent) {
  // Mantenho o painel aberto ao navegar entre o botão e as opções com Tab.
  const perfil = evento.currentTarget as HTMLElement;
  if (!perfil.contains(evento.relatedTarget as Node | null)) fecharPerfil();
}

const identidade = computed(() => {
  const nome = authStore.user?.name.trim() || "Perfil";
  const [primeiroNome, ...sobrenomes] = nome.split(/\s+/);
  const iniciais = nome[0] + (sobrenomes.at(-1)?.[0] ?? "");

  return { primeiroNome, iniciais: iniciais.toUpperCase() };
});

async function sair() {
  if (authStore.saindo) return;

  try {
    await authStore.logout();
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

type OpcaoPerfil = {
  texto: string;
  destino?: string;
  icone: typeof UserRound;
  acao?: () => Promise<void>;
};

const gruposPerfil: { titulo: string; itens: OpcaoPerfil[] }[] = [
  {
    titulo: "",
    itens: [
      { texto: "Meus dados", icone: UserRound, destino: "/infos-usuario/meus-dados" },
    ],
  },
  {
    titulo: "Buscando imóveis",
    itens: [
      { texto: "Favoritos", icone: Heart, destino: "/infos-usuario/favoritos" },
      { texto: "Alertas de anúncios", icone: BellRing, destino: "/infos-usuario/alertas-de-anuncios" },
      { texto: "Histórico de busca", icone: History, destino: "/infos-usuario/historico-de-busca" },
      { texto: "Notificações", icone: Bell, destino: "/infos-usuario/notificacoes" },
      { texto: "Preferências de busca", icone: SlidersHorizontal, destino: "/infos-usuario/preferencias-de-busca" },
    ],
  },
  {
    titulo: "Anunciando imóveis",
    itens: [
      { texto: "Anuncie seu imóvel", icone: HousePlus, destino: "/infos-usuario/anunciar-imovel" },
      { texto: "Sair", icone: LogOut, acao: sair },
    ],
  },
];
</script>

<template>
  <div
    class="perfil"
    @mouseenter="mouseSobrePerfil = true"
    @mouseleave="mouseSobrePerfil = false"
    @focusout="aoSairDoPerfil"
    @keydown.esc="fecharPerfil(); botaoPerfil?.focus()"
  >
    <div v-if="mobile" class="identidade-perfil">
      <span class="avatar-perfil" aria-hidden="true">{{ identidade.iniciais }}</span>
      <div>
        <strong>{{ authStore.user?.name }}</strong>
        <span class="email-perfil">{{ authStore.user?.email }}</span>
      </div>
    </div>
    <button
      v-else
      ref="botaoPerfil"
      type="button"
      class="botao-perfil"
      :aria-expanded="perfilAberto"
      :aria-controls="idPainel"
      :title="authStore.user?.name"
      @click="alternarPerfil"
    >
      <span class="avatar-perfil" aria-hidden="true">{{ identidade.iniciais }}</span>
      <span class="nome-perfil">{{ identidade.primeiroNome }}</span>
      <ChevronDown class="icon-arrow" aria-hidden="true" />
    </button>

    <div
      v-show="mobile || perfilAberto"
      :id="idPainel"
      class="painel-perfil"
      :tabindex="mobile ? undefined : 0"
      role="region"
      aria-label="Opções do perfil"
    >
      <div
        v-for="grupo in gruposPerfil"
        :key="grupo.titulo"
        class="grupo-perfil"
      >
        <p v-if="grupo.titulo" class="titulo-grupo">{{ grupo.titulo }}</p>
        <template v-for="item in grupo.itens" :key="item.texto">
        <NuxtLink v-if="item.destino" :to="item.destino" class="opcao-perfil" @click="fecharPerfil(); emit('navegar')">
          <component :is="item.icone" :size="18" aria-hidden="true" />
          {{ item.texto }}
        </NuxtLink>
        <button
          v-else
          class="opcao-perfil"
          type="button"
          :disabled="!item.acao || authStore.saindo"
          @click="item.acao?.()"
        >
          <component :is="item.icone" :size="18" aria-hidden="true" />
          {{ item.acao === sair && authStore.saindo ? "Saindo…" : item.texto }}
        </button>
        </template>
      </div>
    </div>
  </div>
</template>

<style scoped>
.icon-arrow {
  width: 14px;
  height: 14px;
  color: var(--color-neutral-500);
  transition: transform var(--transition-normal);
}

.perfil {
  position: relative;
}

.botao-perfil,
.opcao-perfil {
  display: flex;
  align-items: center;
  gap: var(--padding-sm);
  background: var(--bg-surface);
  color: var(--color-neutral-700);
  font: inherit;
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
}

.botao-perfil {
  padding: var(--padding-2xs) var(--padding-sm);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-full);
  cursor: pointer;
  transition: border-color var(--transition-fast);
}

.botao-perfil:hover,
.botao-perfil[aria-expanded="true"] {
  border-color: var(--color-accent-500);
  color: var(--color-accent-500);
}

.botao-perfil[aria-expanded="true"] .icon-arrow {
  transform: rotate(180deg);
}

.perfil :focus-visible {
  outline: 3px solid var(--color-focus-ring);
  outline-offset: 2px;
}

.avatar-perfil {
  display: grid;
  place-items: center;
  width: 32px;
  height: 32px;
  border-radius: var(--radius-full);
  color: var(--color-neutral-0);
  background: var(--color-accent-500);
  font-weight: var(--font-semibold);
}

.nome-perfil {
  max-width: 10ch;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Mantenho o hover no espaço entre o botão e o painel. */
.perfil:has(.botao-perfil[aria-expanded="true"])::after {
  content: "";
  position: absolute;
  inset: 100% 0 auto auto;
  width: 300px;
  height: var(--padding-sm);
}

.painel-perfil {
  position: absolute;
  top: calc(100% + var(--padding-sm));
  right: 0;
  z-index: var(--z-dropdown);
  width: 300px;
  max-height: calc(100dvh - 96px);
  overflow-y: auto;
  background: var(--bg-surface);
  border: 1px solid var(--border-color);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-md);
}

.grupo-perfil {
  padding: var(--padding-xs);
}

.grupo-perfil + .grupo-perfil {
  border-top: 1px solid var(--border-color);
}

.titulo-grupo {
  padding: var(--padding-xs) var(--padding-sm);
  font-size: var(--text-sm);
  font-weight: var(--font-semibold);
  color: var(--text-main);
}

.opcao-perfil {
  width: 100%;
  text-decoration: none;
  padding: var(--padding-sm);
  border: 0;
  border-radius: var(--radius-md);
  color: var(--text-muted);
  transition:
    background-color var(--transition-fast),
    color var(--transition-fast);
}

.opcao-perfil:enabled {
  cursor: pointer;
}

.opcao-perfil:hover {
  background-color: var(--color-neutral-100);
  color: var(--color-accent-500);
}

.opcao-perfil svg {
  color: var(--color-accent-500);
}

@media (min-width: 901px) and (max-width: 1100px) {
  .nome-perfil {
    max-width: 7ch;
  }
}
@media (max-width: 900px) {
  .identidade-perfil {
    display: flex;
    align-items: center;
    gap: var(--padding-sm);
    padding: var(--padding-xl) 56px var(--padding-xl) var(--padding-lg);
    background: var(--color-accent-600);
    color: var(--color-neutral-0);
    overflow-wrap: anywhere;
    line-height: var(--leading-tight);
  }

  .identidade-perfil .avatar-perfil {
    flex-shrink: 0;
    width: 44px;
    height: 44px;
    background: var(--bg-surface);
    color: var(--color-accent-600);
  }

  .email-perfil {
    display: block;
    margin-top: var(--padding-3xs);
    font-size: var(--text-sm);
  }

  .painel-perfil {
    position: static;
    width: 100%;
    max-height: none;
    overflow: visible;
    border: 0;
    border-bottom: 6px solid var(--color-neutral-100);
    border-radius: 0;
    box-shadow: none;
  }

  .grupo-perfil + .grupo-perfil {
    border-top: 6px solid var(--color-neutral-100);
  }

  .opcao-perfil {
    min-height: 48px;
    text-align: left;
  }
}
</style>
