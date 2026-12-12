<script setup lang="ts">
import { Heart, Menu, X } from '@lucide/vue'

const authStore = useAuthStore()

const props = defineProps<{
  isMenuOpen: boolean
}>()

const emit = defineEmits<{
  (e: 'toggle-menu'): void
}>()

const handleClick = (): void => {
  emit('toggle-menu')
}
</script>

<template>
  <div class="navbar-container container-alinhado">

    <NuxtLink to="/" class="navbar-logo">
      <div class="logo-icon">
        <NuxtImg src="/meulugar.png" width="200px" alt="Logo do portal imobiliário" format="webp" loading="lazy" />
      </div>
    </NuxtLink>

    <PublicMenuNavegacao />

    <div v-if="!authStore.consultandoSessao" class="actions-desktop">
      <template v-if="!authStore.isAuthenticated">
        <NuxtLink to="/entrar" class="btn-icon" aria-label="Entrar para ver favoritos">
          <Heart class="icon" />
          <span class="badge"></span>
        </NuxtLink>
        <div class="nav-item">
          <NuxtLink to="/entrar" class="nav-link">Entrar</NuxtLink>
        </div>
        <NuxtLink to="/criar-conta" class="btn-primary">Criar conta</NuxtLink>
      </template>

      <template v-else>
        <button type="button" class="btn-icon" aria-label="Favoritos" disabled>
          <Heart class="icon" />
          <span class="badge"></span>
        </button>
        <PublicMenuPerfil />
      </template>
    </div>

    <button class="hamburger-btn" @click="handleClick" aria-label="Abrir menu">
      <Menu v-if="!isMenuOpen" class="icon" />
      <X v-else class="icon" />
    </button>

  </div>
</template>

<style scoped>
/* Contêiner Principal */
.navbar-container {
  height: 80px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo-icon img {
  max-width: 160px;
  display: block;
}

.nav-item {
  position: relative;
  height: 100%;
  display: flex;
  align-items: center;
}

/* Links do Menu */
.nav-link {
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--color-neutral-700);
  text-decoration: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.5rem 0.875rem;
  border-radius: var(--radius-md);
  transition: all var(--transition-fast);
}

.nav-item:hover .nav-link {
  color: var(--color-neutral-900);
  background-color: var(--color-neutral-100);
}

/* Ações Desktop */
.actions-desktop {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.actions-desktop :focus-visible {
  outline: 3px solid var(--color-focus-ring);
  outline-offset: 2px;
}

@media (min-width: 901px) and (max-width: 1100px) {
  .actions-desktop {
    gap: var(--padding-xs);
  }

  .nav-link {
    padding-inline: var(--padding-2xs);
  }
}

.btn-icon {
  position: relative;
  padding: 0.5rem;
  background: transparent;
  border: none;
  color: var(--color-neutral-700);
  border-radius: var(--radius-full);
  cursor: pointer;
  transition: all var(--transition-fast);
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-icon:hover {
  color: var(--color-accent-500);
  background-color: var(--color-neutral-100);
}

.icon {
  width: 20px;
  height: 20px;
}

.badge {
  position: absolute;
  top: 4px;
  right: 4px;
  width: 8px;
  height: 8px;
  background-color: var(--color-accent-500);
  border: 2px solid var(--color-neutral-0);
  border-radius: var(--radius-full);
}

/* Botão Mobile */
.hamburger-btn {
  display: none;
  background: transparent;
  border: none;
  color: var(--color-neutral-700);
  cursor: pointer;
  padding: 0.5rem;
  border-radius: var(--radius-md);
}

.hamburger-btn:hover {
  background-color: var(--color-neutral-100);
}

/* Responsividade */
@media (max-width: 900px) {

  .actions-desktop {
    display: none;
  }

  .hamburger-btn {
    display: block;
  }
}
</style>
