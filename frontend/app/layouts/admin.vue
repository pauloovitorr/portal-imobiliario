<script setup lang="ts">
import type { FetchError } from "ofetch";
import type { PerfilAnunciante } from "~/stores/auth";

const auth = useAuthStore();
const { apiRequest } = useApiRequest();

// Carrego a Inter apenas nas páginas que usam o layout administrativo.
useHead({
  link: [
    {
      rel: "stylesheet",
      href: "https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap",
    },
  ],
});

if (import.meta.client) {
  await auth.restaurarSessao();
  const usuario = auth.user;
  if (usuario && !auth.perfilAnunciante) {
    try {
      const resposta = await apiRequest<{ perfil: PerfilAnunciante }>("/perfil");
      if (auth.user === usuario) auth.perfilAnunciante = resposta.perfil;
    } catch (erro) {
      if ((erro as FetchError).statusCode !== 404) {
        console.warn("Não foi possível carregar o perfil do anunciante.");
      }
    }
  }
}
</script>

<template>
  <div class="estrutura-admin">
    <AdminTopo class="topo-admin" />
    <AdminMenuLateral class="menu-lateral" />
    <main class="conteudo-admin admin-superficie">
      <slot />
    </main>
    <AdminMenuMobile />
  </div>
</template>

<style scoped>
.estrutura-admin {
  font-family: var(--admin-font-family);
  display: grid;
  grid-template-columns: 88px minmax(0, 1fr);
  grid-template-rows: 80px minmax(0, 1fr);
  grid-template-areas:
    "topo topo"
    "menu conteudo";
  height: 100dvh;
  padding: 0 var(--padding-md) var(--padding-md) 0;
  background: var(--admin-bg);
}

.topo-admin {
  grid-area: topo;
}

.menu-lateral {
  grid-area: menu;
  overflow-y: auto;
}

.conteudo-admin {
  grid-area: conteudo;
  overflow: auto;
  border-radius: var(--radius-xl);
}

@media (min-width: 769px) and (max-width: 1024px) {
  .estrutura-admin {
    grid-template-columns: 80px minmax(0, 1fr);
  }
}

@media (max-width: 768px) {
  .estrutura-admin {
    grid-template-rows: 60px minmax(0, 1fr);
    grid-template-columns: minmax(0, 1fr);
    grid-template-areas: "topo" "conteudo";
    padding: 0;
  }

  .menu-lateral {
    display: none;
  }

  .conteudo-admin {
    border: 0;
    border-radius: 0;
    box-shadow: none;
    padding-bottom: calc(
      var(--admin-nav-height) + var(--admin-nav-bottom) + var(--padding-md)
    );
  }

  .estrutura-admin:has(dialog[open]) .conteudo-admin {
    overflow: hidden;
  }
}
</style>
