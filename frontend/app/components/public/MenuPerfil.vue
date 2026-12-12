<script setup lang="ts">
import {
  Bell, BellRing, ChevronDown, Heart, History, House, HousePlus,
  LogOut, UserRound,
} from '@lucide/vue'

const authStore = useAuthStore()
const perfil = ref<HTMLElement | null>(null)
const botaoPerfil = ref<HTMLButtonElement | null>(null)
const perfilAberto = ref(false)

const nomes = computed(() => authStore.user?.name.trim().split(/\s+/) ?? [])
const primeiroNome = computed(() => nomes.value[0] || 'Perfil')
const iniciais = computed(() => {
  const primeiro = primeiroNome.value.charAt(0)
  const ultimo = nomes.value.length > 1 ? nomes.value.at(-1)?.charAt(0) : ''
  return (primeiro + (ultimo ?? '')).toUpperCase()
})

const gruposPerfil = [
  { titulo: '', itens: [
    { texto: 'Meu Lugar', icone: House },
    { texto: 'Meus dados', icone: UserRound },
  ] },
  { titulo: 'Buscando imóveis', itens: [
    { texto: 'Favoritos', icone: Heart },
    { texto: 'Alertas de anúncios', icone: BellRing },
    { texto: 'Histórico de busca', icone: History },
  ] },
  { titulo: 'Anunciando imóveis', itens: [
    { texto: 'Anuncie seu imóvel', icone: HousePlus },
    { texto: 'Notificações', icone: Bell },
    { texto: 'Sair', icone: LogOut },
  ] },
]

function fecharAoSair(evento: Event) {
  if (!perfil.value?.contains(evento.target as Node)) perfilAberto.value = false
}

function fecharComEscape() {
  if (!perfilAberto.value) return
  perfilAberto.value = false
  botaoPerfil.value?.focus()
}

// Escuto cliques e mudanças de foco fora do perfil só enquanto o painel está aberto.
watch(perfilAberto, (aberto, _anterior, limpar) => {
  if (!aberto) return
  document.addEventListener('pointerdown', fecharAoSair)
  document.addEventListener('focusin', fecharAoSair)
  limpar(() => {
    document.removeEventListener('pointerdown', fecharAoSair)
    document.removeEventListener('focusin', fecharAoSair)
  })
})
</script>

<template>
  <div ref="perfil" class="perfil" @keydown.esc="fecharComEscape">
    <button
      ref="botaoPerfil"
      type="button"
      class="botao-perfil"
      :aria-expanded="perfilAberto"
      aria-controls="painel-perfil"
      :title="authStore.user?.name"
      @click="perfilAberto = !perfilAberto"
    >
      <span class="avatar-perfil" aria-hidden="true">{{ iniciais }}</span>
      <span class="nome-perfil">{{ primeiroNome }}</span>
      <ChevronDown class="icon-arrow" aria-hidden="true" />
    </button>

    <div v-show="perfilAberto" id="painel-perfil" class="painel-perfil"
      tabindex="0" role="region" aria-label="Opções do perfil">
      <div v-for="grupo in gruposPerfil" :key="grupo.titulo" class="grupo-perfil">
        <p v-if="grupo.titulo" class="titulo-grupo">{{ grupo.titulo }}</p>
        <button v-for="item in grupo.itens" :key="item.texto"
          class="opcao-perfil" type="button" disabled>
          <component :is="item.icone" :size="18" aria-hidden="true" />
          {{ item.texto }}
        </button>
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
  border-radius: var(--radius-md);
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
  padding: var(--padding-sm);
  border: 0;
  border-radius: var(--radius-md);
  color: var(--text-muted);
  transition: background-color var(--transition-fast), color var(--transition-fast);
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
</style>
