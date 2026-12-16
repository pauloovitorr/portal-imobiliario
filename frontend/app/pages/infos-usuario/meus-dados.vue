<script setup lang="ts">
definePageMeta({
  layout: "paginas-portal-logado",
  title: "Meus dados",
});
const conta = useAuthStore();
const nome = ref("");
const telefone = ref("");

watch(() => conta.user, (usuario) => {
  nome.value = usuario?.name ?? "";
  telefone.value = usuario?.telefone ?? "";
}, { immediate: true });
</script>

<template>
  <section class="dados-pessoais" aria-labelledby="titulo-dados">
    <h2 id="titulo-dados">Dados pessoais</h2>
    <form @submit.prevent>
      <label for="conta-nome">Nome completo</label>
      <input id="conta-nome" v-model="nome" autocomplete="name" :disabled="!conta.user" />
      <label for="conta-telefone">Telefone</label>
      <input id="conta-telefone" v-model="telefone" v-maska="{ mask: ['(##) ####-####', '(##) #####-####'] }"
        type="tel" autocomplete="tel-national" :disabled="!conta.user" />
      <label for="conta-email">E-mail</label>
      <input id="conta-email" :value="conta.user?.email" type="email" disabled />
      <button type="submit" class="btn-primary" disabled>Salvar alterações</button>
      <small>O salvamento dos dados estará disponível em breve.</small>
    </form>
    <NuxtLink class="preferencias" to="/infos-usuario/preferencias-de-busca">Ver preferências de busca</NuxtLink>
  </section>
</template>

<style scoped>
.dados-pessoais { padding: var(--padding-xl); background: var(--bg-surface); border: var(--admin-border); border-radius: var(--radius-lg); }
h2 { font-size: var(--text-xl); }
form {
  display: grid;
  max-width: 520px;
  margin-block: var(--padding-xl);
  gap: var(--padding-xs);
}
input {
  min-width: 0;
  margin-bottom: var(--padding-sm);
  padding: var(--padding-sm) var(--padding-md);
  background: var(--bg-surface);
  color: var(--text-main);
  border: 1px solid var(--color-neutral-300);
  border-radius: var(--radius-md);
  font: inherit;
}
input:focus-visible { outline: 2px solid var(--color-accent-500); }
input:disabled { background: var(--color-neutral-100); color: var(--text-muted); }
button:disabled { justify-self: start; border: 0; opacity: .65; cursor: not-allowed; }
small { color: var(--text-muted); }
.preferencias { color: var(--color-accent-600); font-weight: var(--font-semibold); }
</style>
