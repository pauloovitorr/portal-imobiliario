<script setup lang="ts">
definePageMeta({
  layout: "paginas-portal-logado",
  title: "Meus dados",
});
const conta = useAuthStore();
</script>

<template>
  <section class="dados-pessoais" aria-labelledby="titulo-dados">
    <h2 id="titulo-dados">Dados pessoais</h2>
    <dl>
      <dt>Nome completo</dt>
      <dd>{{ conta.user?.name || "—" }}</dd>
      <dt>E-mail</dt>
      <dd>{{ conta.user?.email || "—" }}</dd>
    </dl>
    <NuxtLink class="preferencias" to="/infos-usuario/preferencias-de-busca">Ver preferências de busca</NuxtLink>
  </section>
</template>

<style scoped>
.dados-pessoais { padding: var(--padding-xl); background: var(--bg-surface); border: var(--admin-border); border-radius: var(--radius-lg); }
h2 { font-size: var(--text-xl); }
dl { max-width: 520px; margin-block: var(--padding-xl); }
dt { margin-top: var(--padding-md); color: var(--text-muted); font-size: var(--text-sm); }
dd { margin-top: var(--padding-3xs); padding: var(--padding-sm) var(--padding-md); border-radius: var(--radius-sm); background: var(--bg-app); overflow-wrap: anywhere; }
.preferencias { color: var(--color-accent-600); font-weight: var(--font-semibold); }
</style>
