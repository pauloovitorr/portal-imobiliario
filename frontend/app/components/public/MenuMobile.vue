<script setup lang="ts">
import { ref } from 'vue';
import { X, ChevronDown, Heart } from '@lucide/vue';

const props = defineProps<{
  isMenuOpen: boolean
}>()

const emit = defineEmits<{
  (e: 'close-menu'): void
}>()

const authStore = useAuthStore();
const openSubmenu = ref<string | null>(null);

const toggleSubmenu = (menu: string): void => {
  openSubmenu.value = openSubmenu.value === menu ? null : menu;
}

const handleClose = (): void => {
  openSubmenu.value = null;
  emit('close-menu');
}

watch(() => authStore.isAuthenticated, (autenticado) => {
  if (!autenticado && props.isMenuOpen) handleClose()
})

// Travo a página enquanto a gaveta está aberta e restauro a rolagem ao fechar.
watch(() => props.isMenuOpen, (aberto, _anterior, limpar) => {
  if (!aberto) return

  const pagina = document.documentElement
  const overflowAnterior = pagina.style.overflow
  pagina.style.overflow = 'hidden'

  const desktop = window.matchMedia('(min-width: 901px)')
  desktop.addEventListener('change', handleClose)
  limpar(() => {
    pagina.style.overflow = overflowAnterior
    desktop.removeEventListener('change', handleClose)
  })
})
</script>

<template>
  <Teleport to="body">
    <Transition name="slide-fade">
      <div v-if="isMenuOpen" class="menu-mobile-container">
        <div class="fundo-escuro" @click="handleClose"></div>

        <aside class="gaveta-mobile" :class="{ autenticado: authStore.isAuthenticated }" @keydown.esc="handleClose">
          <div class="gaveta-header">


            <NuxtLink v-if="!authStore.isAuthenticated" to="/" class="navbar-logo">
              <div class="logo-icon">
                <NuxtImg src="/meulugar.png" width="200px" alt="Logo do portal imobiliário" format="webp"
                  loading="lazy" />
              </div>
            </NuxtLink>

            <button class="btn-fechar" @click="handleClose" aria-label="Fechar menu">
              <X class="icon" />
            </button>
          </div>

          <div class="gaveta-conteudo">
            <PublicMenuPerfil v-if="authStore.isAuthenticated" mobile @navegar="handleClose" />
            <nav class="nav-mobile-menu">

              <div class="nav-mobile-item">
                <button class="nav-mobile-trigger" :class="{ 'is-open': openSubmenu === 'comprar' }"
                  @click="toggleSubmenu('comprar')">
                  <span>Comprar</span>
                  <ChevronDown class="icon-arrow" />
                </button>

                <div class="accordion-wrapper" :class="{ 'is-expanded': openSubmenu === 'comprar' }">
                  <div class="submenu-mobile">
                    <a href="#" class="submenu-link" @click="handleClose">Casas</a>
                    <a href="#" class="submenu-link" @click="handleClose">Apartamentos</a>
                    <a href="#" class="submenu-link" @click="handleClose">Terrenos</a>
                    <a href="#" class="submenu-link" @click="handleClose">Lançamentos</a>
                  </div>
                </div>
              </div>

              <div class="nav-mobile-item">
                <button class="nav-mobile-trigger" :class="{ 'is-open': openSubmenu === 'alugar' }"
                  @click="toggleSubmenu('alugar')">
                  <span>Alugar</span>
                  <ChevronDown class="icon-arrow" />
                </button>

                <div class="accordion-wrapper" :class="{ 'is-expanded': openSubmenu === 'alugar' }">
                  <div class="submenu-mobile">
                    <a href="#" class="submenu-link" @click="handleClose">Apartamentos</a>
                    <a href="#" class="submenu-link" @click="handleClose">Casas</a>
                    <a href="#" class="submenu-link" @click="handleClose">Casas em Condomínio</a>
                  </div>
                </div>
              </div>

              <a href="#" class="nav-mobile-link" @click="handleClose">Buscar imobiliárias</a>
              <NuxtLink v-if="!authStore.consultandoSessao"
                :to="authStore.isAuthenticated ? '/infos-usuario/anunciar-imovel' : '/entrar?continuar=anunciar-imovel'"
                class="nav-mobile-link" @click="handleClose">Anunciar imóvel</NuxtLink>
              <NuxtLink v-if="!authStore.consultandoSessao && !authStore.isAuthenticated"
                to="/entrar?continuar=favoritos" class="nav-mobile-link fav-link" @click="handleClose">
                <span>Favoritos</span>
                <Heart class="icon-sm" />
              </NuxtLink>
            </nav>

            <div v-if="!authStore.consultandoSessao && !authStore.isAuthenticated" class="acoes-mobile">
              <NuxtLink to="/entrar" class="btn-secondary" @click="handleClose">Entrar</NuxtLink>
              <NuxtLink to="/criar-conta" class="btn-primary" @click="handleClose">Criar conta</NuxtLink>
            </div>
          </div>
        </aside>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
/* Contêiner Geral da Gaveta Mobile */
.menu-mobile-container {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  height: 100dvh;
  z-index: var(--z-modal);
  display: flex;
  justify-content: flex-end;
  overflow: hidden;
}

.logo-icon img {
  max-width: 150px;
  display: block;
}

/* Fundo Escurecido / Overlay */
.fundo-escuro {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(31, 23, 26, 0.4);
  backdrop-filter: blur(4px);
}

/* Gaveta Lateral (Drawer) */
.gaveta-mobile {
  position: relative;
  z-index: calc(var(--z-modal) + 1);
  width: 85vw;
  max-width: 340px;
  height: 100%;
  background-color: var(--bg-surface);
  box-shadow: var(--shadow-lg);
  display: flex;
  flex-direction: column;
  padding: 1.5rem;
  box-sizing: border-box;
}

/* Cabeçalho */
.gaveta-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-bottom: 1rem;
  border-bottom: 1px solid var(--border-color);
  margin-bottom: 1rem;
  flex-shrink: 0;
}

.btn-fechar {
  background: transparent;
  border: none;
  color: var(--color-neutral-700);
  cursor: pointer;
  padding: var(--padding-btn-sm);
  border-radius: var(--radius-md);
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background-color var(--transition-fast);
}

.btn-fechar:hover {
  background-color: var(--color-neutral-100);
}

.icon {
  width: 24px;
  height: 24px;
}

.icon-sm {
  width: 18px;
  height: 18px;
}

/* Conteúdo Rolável */
.gaveta-conteudo {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 100%;
  overflow-y: auto;
  overscroll-behavior: contain;
}

.autenticado {
  padding: 0;
}

.autenticado .gaveta-header {
  position: absolute;
  top: var(--padding-xs);
  right: var(--padding-xs);
  z-index: 1;
  margin: 0;
  padding: 0;
  border: 0;
}

.autenticado .btn-fechar {
  padding: var(--padding-xs);
  background: var(--bg-surface);
  color: var(--color-accent-600);
  box-shadow: var(--shadow-sm);
}

.autenticado .gaveta-conteudo {
  display: block;
}

.autenticado .nav-mobile-menu {
  padding: var(--padding-xs) var(--padding-xs) var(--padding-xl);
}

/* Links & Menus Mobile */
.nav-mobile-menu {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.nav-mobile-link,
.nav-mobile-trigger {
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.875rem 1rem;
  font-size: var(--text-base);
  font-weight: var(--font-medium);
  color: var(--color-neutral-700);
  text-decoration: none;
  background: transparent;
  border: none;
  border-radius: var(--radius-md);
  cursor: pointer;
  box-sizing: border-box;
  transition: all var(--transition-fast);
}

.nav-mobile-link:hover,
.nav-mobile-trigger:hover {
  background-color: var(--color-neutral-100);
  color: var(--color-neutral-900);
}

.nav-mobile-link:active,
.nav-mobile-trigger:active {
  transform: scale(0.98);
}

.nav-mobile-trigger.is-open {
  color: var(--color-accent-500);
  background-color: var(--color-neutral-100);
  font-weight: var(--font-semibold);
}

/* Rotação do Ícone de Seta */
.icon-arrow {
  width: 18px;
  height: 18px;
  transition: transform var(--transition-normal);
}

.nav-mobile-trigger.is-open .icon-arrow {
  transform: rotate(180deg);
}

/* --- ANIMAÇÃO DO ACORDEÃO --- */
.accordion-wrapper {
  display: grid;
  grid-template-rows: 0fr;
  transition: grid-template-rows var(--transition-normal);
}

.accordion-wrapper.is-expanded {
  grid-template-rows: 1fr;
}

.submenu-mobile {
  overflow: hidden;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  padding-left: 1rem;
  transition: opacity var(--transition-fast);
  opacity: 0;
}

.accordion-wrapper.is-expanded .submenu-mobile {
  opacity: 1;
  padding-top: 0.25rem;
  padding-bottom: 0.5rem;
}

/* Links Internos do Submenu */
.submenu-link {
  display: block;
  padding: 0.625rem 0.875rem;
  font-size: var(--text-sm);
  color: var(--color-neutral-500);
  text-decoration: none;
  border-radius: var(--radius-md);
  transition: all var(--transition-fast);
}

.submenu-link:hover {
  color: var(--color-accent-500);
  background-color: var(--color-neutral-100);
}

/* Favoritos com Alinhamento */
.fav-link {
  justify-content: space-between;
}

/* Rodapé */
.acoes-mobile {
  margin-top: 1.5rem;
  padding-top: 1rem;
  border-top: 1px solid var(--border-color);
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  flex-shrink: 0;
}

@media (max-width: 480px) {
  .gaveta-mobile {
    width: 100vw;
    max-width: 100vw;
  }
}

/* Transições da Gaveta Mobile */
.slide-fade-enter-active,
.slide-fade-leave-active {
  transition: opacity var(--transition-normal);
}

.slide-fade-enter-active .gaveta-mobile,
.slide-fade-leave-active .gaveta-mobile {
  transition: transform var(--transition-bounce);
}

.slide-fade-enter-from,
.slide-fade-leave-to {
  opacity: 0;
}

.slide-fade-enter-from .gaveta-mobile,
.slide-fade-leave-to .gaveta-mobile {
  transform: translateX(100%);
}
</style>
