<script setup lang="ts">
import { ChevronDown } from '@lucide/vue'
const authStore = useAuthStore()
</script>

<template>
  <nav class="nav-desktop">

    <ul class="nav-menu">
      <li class="nav-item has-dropdown">
        <div class="nav-item-title">
          <span>Comprar</span>
          <ChevronDown class="icon-arrow" />
        </div>

        <div class="dropdown-menu">
          <ul class="dropdown-list">
            <li><a href="#" class="dropdown-link">Casas</a></li>
            <li><a href="#" class="dropdown-link">Apartamentos</a></li>
            <li><a href="#" class="dropdown-link">Terrenos</a></li>
            <li><a href="#" class="dropdown-link">Lançamentos</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item has-dropdown">
        <div class="nav-item-title">
          <span>Alugar</span>
          <ChevronDown class="icon-arrow" />
        </div>

        <div class="dropdown-menu">
          <ul class="dropdown-list">
            <li><a href="#" class="dropdown-link">Apartamentos</a></li>
            <li><a href="#" class="dropdown-link">Casas</a></li>
            <li><a href="#" class="dropdown-link">Casas em Condomínio</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a href="#" class="nav-link">Buscar imobiliárias</a>
      </li>
      <li v-if="!authStore.consultandoSessao" class="nav-item">
        <NuxtLink :to="authStore.isAuthenticated ? '/infos-usuario/anunciar-imovel' : '/entrar?continuar=anunciar-imovel'"
          class="nav-link">Anunciar imóvel</NuxtLink>
      </li>
    </ul>

  </nav>
</template>

<style scoped>
/* Navegação Desktop */
.nav-desktop {
  height: 100%;
  display: flex;
  align-items: center;
}

.nav-menu {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  list-style: none;
  margin: 0;
  padding: 0;
  height: 100%;
}

.nav-item {
  position: relative;
  height: 100%;
  display: flex;
  align-items: center;
}

/* Links do Menu */
.nav-link,
.nav-item-title {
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

.nav-item:hover .nav-link,
.nav-item:hover .nav-item-title {
  color: var(--color-neutral-900);
  background-color: var(--color-neutral-100);
}

.icon-arrow {
  width: 14px;
  height: 14px;
  color: var(--color-neutral-500);
  transition: transform var(--transition-normal);
}

.has-dropdown:hover .icon-arrow {
  transform: rotate(180deg);
  color: var(--color-accent-500);
}

.dropdown-menu {
  position: absolute;
  top: calc(100% - 12px);
  left: 50%;
  transform: translateX(-50%) translateY(10px) scale(0.95);
  min-width: 220px;

  /* background-color: var(--bg-glass-card);
    backdrop-filter: blur(20px) saturate(180%);
  -webkit-backdrop-filter: blur(20px) saturate(180%); */

  background-color: var(--color-neutral-0);

  border: 1px solid var(--border-glass-card);
  border-radius: var(--radius-xl);

  box-shadow: var(--shadow-hover);
  padding: 0.5rem;

  opacity: 0;
  visibility: hidden;
  transition: opacity var(--transition-normal), transform var(--transition-normal), visibility var(--transition-normal);
  z-index: var(--z-dropdown);
  pointer-events: none;
}

/* Ponte invisível para garantir a passagem fluida do mouse */
.dropdown-menu::before {
  content: '';
  position: absolute;
  top: -15px;
  left: 0;
  width: 100%;
  height: 15px;
}

.has-dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  pointer-events: auto;
  transform: translateX(-50%) translateY(0) scale(1);
}

.dropdown-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 0.125rem;
}

.dropdown-link {
  display: block;
  padding: 0.625rem 0.875rem;
  font-size: var(--text-sm);
  font-weight: var(--font-medium);
  color: var(--color-neutral-700);
  text-decoration: none;
  border-radius: var(--radius-md);
  transition: all var(--transition-fast);
}

.dropdown-link:hover {
  background-color: var(--color-neutral-100);
  color: var(--color-neutral-900);
}

@media (min-width: 901px) and (max-width: 1100px) {
  .nav-menu {
    gap: var(--padding-xs);
  }

  .nav-link, .nav-item-title {
    padding-inline: var(--padding-2xs);
  }
}

@media (max-width: 900px) {
  .nav-desktop {
    display: none;
  }
}
</style>
